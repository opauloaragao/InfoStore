<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/loja/config/app.php";
require_once BASE_PATH . "/auth-cliente.php";

$pedidoId  = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$clienteId = $_SESSION['cliente_id'];

if ($pedidoId <= 0) {
    die("Pedido inválido.");
}

/* busca o ebook REAL ligado ao pedido */
$stmt = $conn->prepare("
    SELECT e.arquivo
    FROM pedidos p
    INNER JOIN ebooks e ON e.id = p.ebook_id
    WHERE p.id = ?
      AND p.cliente_id = ?
      AND p.status = 'pago'
    LIMIT 1
");
$stmt->bind_param("ii", $pedidoId, $clienteId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Download não autorizado.");
}

$ebook = $result->fetch_assoc();

if (empty($ebook['arquivo'])) {
    die("Arquivo do ebook não registrado.");
}

/* caminho absoluto REAL */
$arquivo = BASE_PATH . "/uploads/ebooks/" . $ebook['arquivo'];

if (!file_exists($arquivo)) {
    die("Arquivo não encontrado.");
}

/* headers corretos */
header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=\"" . basename($arquivo) . "\"");
header("Content-Length: " . filesize($arquivo));
header("Cache-Control: private");
header("Pragma: private");

readfile($arquivo);
exit;
