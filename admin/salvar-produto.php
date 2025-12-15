<?php
session_start();
include "../config.php";
if (!isset($_SESSION['admin'])) exit;

$img = $_FILES['imagem']['name'];
$pdf = $_FILES['arquivo']['name'];

move_uploaded_file($_FILES['imagem']['tmp_name'], "../img/$img");
move_uploaded_file($_FILES['arquivo']['tmp_name'], "../uploads/ebooks/$pdf");

$stmt = $conn->prepare("INSERT INTO ebooks (titulo, slug, descricao, preco, imagem, arquivo)
VALUES (?, ?, ?, ?, ?, ?)");

$stmt->bind_param(
    "sssiss",
    $_POST['titulo'],
    $_POST['slug'],
    $_POST['descricao'],
    $_POST['preco'],
    $img,
    $pdf
);

$stmt->execute();
header("Location: produtos.php");
