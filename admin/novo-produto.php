<?php session_start(); if (!isset($_SESSION['admin'])) header("Location: login.php"); ?>

<h2>Novo eBook</h2>

<form action="salvar-produto.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="titulo" placeholder="Título" required><br><br>
    <input type="text" name="slug" placeholder="Slug" required><br><br>
    <textarea name="descricao" placeholder="Descrição" required></textarea><br><br>
    <input type="number" step="0.01" name="preco" placeholder="Preço" required><br><br>
    <input type="file" name="imagem" required><br><br>
    <input type="file" name="arquivo" required><br><br>
    <button type="submit">Salvar</button>
</form>
