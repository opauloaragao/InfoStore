<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/loja/config/app.php";
require_once BASE_PATH . "/auth-cliente.php";

$clienteId = $_SESSION['cliente_id'];
$ebookId   = $_POST['ebook_id'] ?? 0;

/* valida ebook */
$check = $conn->prepare("SELECT id FROM ebooks WHERE id = ?");
$check->bind_param("i", $ebookId);
$check->execute();
$check->store_result();

if ($check->num_rows === 0) {
    die("Ebook inválido.");
}

/* evita compra duplicada */
$verifica = $conn->prepare("
    SELECT id FROM pedidos
    WHERE cliente_id = ? AND ebook_id = ?
");
$verifica->bind_param("ii", $clienteId, $ebookId);
$verifica->execute();
$verifica->store_result();

if ($verifica->num_rows > 0) {
    header("Location: meus-pedidos.php?erro=ja_comprado");
    exit;
}

/* cria pedido */
$stmt = $conn->prepare("
    INSERT INTO pedidos (cliente_id, ebook_id, status)
    VALUES (?, ?, 'pago')
");
$stmt->bind_param("ii", $clienteId, $ebookId);
$stmt->execute();

/* 🚀 REDIRECIONA PARA MEUS PEDIDOS */
header("Location: meus-pedidos.php?sucesso=1");
exit;
