<?php
session_start();
include "../config.php";

if (!isset($_SESSION['admin'])) {
    exit;
}

$id = $_GET['id'] ?? 0;

// Buscar arquivos para deletar
$stmt = $conn->prepare("SELECT imagem, arquivo FROM ebooks WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$ebook = $result->fetch_assoc();

if ($ebook) {
    // Apagar arquivos
    @unlink("../img/" . $ebook['imagem']);
    @unlink("../uploads/ebooks/" . $ebook['arquivo']);

    // Apagar registro
    $stmt = $conn->prepare("DELETE FROM ebooks WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: produtos.php");
