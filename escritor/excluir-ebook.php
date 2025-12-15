<?php
include "../config.php";
include "auth-escritor.php";

$escritor_id = $_SESSION['escritor_id'];
$ebook_id = intval($_GET['id']);

// Buscar eBook
$stmt = $conn->prepare("SELECT * FROM ebooks WHERE id=? AND escritor_id=?");
$stmt->bind_param("ii", $ebook_id, $escritor_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0) {
    die("Ebook não encontrado ou você não tem permissão.");
}

$ebook = $result->fetch_assoc();

// Deletar arquivos físicos
if(file_exists("../img/".$ebook['imagem'])) unlink("../img/".$ebook['imagem']);
if(file_exists("../uploads/ebooks/".$ebook['arquivo'])) unlink("../uploads/ebooks/".$ebook['arquivo']);

// Deletar do banco
$stmt = $conn->prepare("DELETE FROM ebooks WHERE id=? AND escritor_id=?");
$stmt->bind_param("ii", $ebook_id, $escritor_id);
$stmt->execute();

header("Location: admin-escritor.php");
exit;
?>
