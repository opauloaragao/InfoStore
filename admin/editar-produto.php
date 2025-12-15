<?php
session_start();
include "../config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM ebooks WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$ebook = $result->fetch_assoc();

if (!$ebook) {
    die("Produto não encontrado");
}
?>

<h2>Editar eBook</h2>

<form action="atualizar-produto.php" method="POST" enctype="multipart/form-data">

    <input type="hidden" name="id" value="<?= $ebook['id'] ?>">

    <input type="text" name="titulo" value="<?= htmlspecialchars($ebook['titulo']) ?>" required><br><br>

    <input type="text" name="slug" value="<?= htmlspecialchars($ebook['slug']) ?>" required><br><br>

    <textarea name="descricao" required><?= htmlspecialchars($ebook['descricao']) ?></textarea><br><br>

    <input type="number" step="0.01" name="preco" value="<?= $ebook['preco'] ?>" required><br><br>

    <p>Imagem atual:</p>
    <img src="../img/<?= $ebook['imagem'] ?>" width="120"><br><br>
    <input type="file" name="imagem"><br><br>

    <p>Arquivo PDF atual:</p>
    <small><?= $ebook['arquivo'] ?></small><br><br>
    <input type="file" name="arquivo"><br><br>

    <button type="submit">Atualizar</button>
</form>
