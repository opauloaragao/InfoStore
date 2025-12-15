<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/loja/config/app.php";
require_once BASE_PATH . "/auth-cliente.php";


// Sessão padronizada
$cliente_id = $_SESSION['cliente_id'] ?? 0;
$ebook_id   = $_POST['ebook_id'] ?? 0;

if (!$cliente_id || !$ebook_id) {
    die("Dados inválidos.");
}

/* Verifica se o ebook existe */
$check = $conn->prepare("SELECT id FROM ebooks WHERE id = ?");
$check->bind_param("i", $ebook_id);
$check->execute();
$check->store_result();

if ($check->num_rows === 0) {
    die("Ebook inválido.");
}

/* Evita compra duplicada */
$verifica = $conn->prepare("
    SELECT id
    FROM pedidos
    WHERE cliente_id = ? AND ebook_id = ?
");
$verifica->bind_param("ii", $cliente_id, $ebook_id);
$verifica->execute();
$verifica->store_result();

if ($verifica->num_rows > 0) {
    header("Location: " . BASE_URL . "/meus-pedidos.php?erro=ja_comprado");
    exit;
}

/* Insere pedido (simulando pagamento aprovado) */
$stmt = $conn->prepare("
    INSERT INTO pedidos (cliente_id, ebook_id, status)
    VALUES (?, ?, 'pago')
");
$stmt->bind_param("ii", $cliente_id, $ebook_id);
$stmt->execute();

/* Redireciona para pedidos */
header("Location: " . BASE_URL . "/meus-pedidos.php?sucesso=1");
exit;
