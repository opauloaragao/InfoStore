<?php
session_start();
include "../config.php";

if (!isset($_SESSION['admin'])) {
    exit;
}

$id = $_POST['id'];
$titulo = $_POST['titulo'];
$slug = $_POST['slug'];
$descricao = $_POST['descricao'];
$preco = $_POST['preco'];

// Buscar produto atual
$stmt = $conn->prepare("SELECT imagem, arquivo FROM ebooks WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$atual = $stmt->get_result()->fetch_assoc();

$imagem = $atual['imagem'];
$arquivo = $atual['arquivo'];

// Se nova imagem enviada
if (!empty($_FILES['imagem']['name'])) {
    $imagem = $_FILES['imagem']['name'];
    move_uploaded_file($_FILES['imagem']['tmp_name'], "../img/$imagem");
}

// Se novo PDF enviado
if (!empty($_FILES['arquivo']['name'])) {
    $arquivo = $_FILES['arquivo']['name'];
    move_uploaded_file($_FILES['arquivo']['tmp_name'], "../uploads/ebooks/$arquivo");
}

$stmt = $conn->prepare("
    UPDATE ebooks 
    SET titulo = ?, slug = ?, descricao = ?, preco = ?, imagem = ?, arquivo = ?
    WHERE id = ?
");

$stmt->bind_param(
    "sssissi",
    $titulo,
    $slug,
    $descricao,
    $preco,
    $imagem,
    $arquivo,
    $id
);

$stmt->execute();

header("Location: produtos.php");
