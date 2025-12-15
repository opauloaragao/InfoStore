<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>

<h1>Painel Admin</h1>

<ul>
    <li><a href="produtos.php">Gerenciar Produtos</a></li>
    <li><a href="logout.php">Sair</a></li>
</ul>
