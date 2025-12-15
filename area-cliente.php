<?php
session_start();
include "config.php";

if (!isset($_SESSION['cliente'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['cliente'];

$stmt = $conn->prepare("SELECT nome FROM clientes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$cliente = $stmt->get_result()->fetch_assoc();
?>

<h1>Área do Cliente</h1>
<p>Bem-vindo, <strong><?= $cliente['nome'] ?></strong></p>

<ul>
    <li>Meus pedidos (em breve)</li>
    <li>Meus downloads (em breve)</li>
    <li><a href="logout-cliente.php">Sair</a></li>
</ul>
