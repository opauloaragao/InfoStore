<?php
include "../config.php";
include "auth-escritor.php";

$escritor_id = $_SESSION['escritor_id'];
$ebook_id = intval($_GET['id']);

// Buscar eBook do escritor
$stmt = $conn->prepare("SELECT * FROM ebooks WHERE id = ? AND escritor_id = ?");
$stmt->bind_param("ii", $ebook_id, $escritor_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0) {
    die("Ebook não encontrado ou você não tem permissão.");
}

$ebook = $result->fetch_assoc();
$msg = "";

if(isset($_POST['editar'])) {
    $titulo = trim($_POST['titulo']);
    $slug = strtolower(str_replace(' ', '-', preg_replace("/[^a-zA-Z0-9\s]/", "", $titulo)));
    $descricao = trim($_POST['descricao']);
    $preco = floatval($_POST['preco']);

    // Atualizar imagem se enviado
    if(isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $img_nome = time() . "_" . basename($_FILES['imagem']['name']);
        move_uploaded_file($_FILES['imagem']['tmp_name'], "../img/".$img_nome);
    } else {
        $img_nome = $ebook['imagem'];
    }

    // Atualizar PDF se enviado
    if(isset($_FILES['arquivo']) && $_FILES['arquivo']['error'] == 0) {
        $pdf_nome = time() . "_" . basename($_FILES['arquivo']['name']);
        move_uploaded_file($_FILES['arquivo']['tmp_name'], "../uploads/ebooks/".$pdf_nome);
    } else {
        $pdf_nome = $ebook['arquivo'];
    }

    // Atualizar no banco
    $stmt = $conn->prepare("
        UPDATE ebooks
        SET titulo=?, slug=?, descricao=?, preco=?, imagem=?, arquivo=?
        WHERE id=? AND escritor_id=?
    ");
    $stmt->bind_param("sssdssii", $titulo, $slug, $descricao, $preco, $img_nome, $pdf_nome, $ebook_id, $escritor_id);
    $stmt->execute();

    $msg = "Ebook atualizado com sucesso!";
    $ebook['titulo'] = $titulo;
    $ebook['descricao'] = $descricao;
    $ebook['preco'] = $preco;
    $ebook['imagem'] = $img_nome;
    $ebook['arquivo'] = $pdf_nome;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar eBook | Painel Escritor</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container py-5">
    <h2 class="mb-4">Editar eBook</h2>

    <?php if($msg) echo "<div class='alert alert-success'>$msg</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Título</label>
            <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($ebook['titulo']); ?>" required>
        </div>

        <div class="mb-3">
            <label>Descrição</label>
            <textarea name="descricao" class="form-control" rows="5" required><?= htmlspecialchars($ebook['descricao']); ?></textarea>
        </div>

        <div class="mb-3">
            <label>Preço (R$)</label>
            <input type="number" step="0.01" name="preco" class="form-control" value="<?= $ebook['preco']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Imagem Atual</label><br>
            <img src="../img/<?= $ebook['imagem']; ?>" height="100" alt="">
        </div>
        <div class="mb-3">
            <label>Alterar Imagem</label>
            <input type="file" name="imagem" accept="image/*" class="form-control">
        </div>

        <div class="mb-3">
            <label>Arquivo PDF Atual</label><br>
            <a href="../uploads/ebooks/<?= $ebook['arquivo']; ?>" target="_blank"><?= $ebook['arquivo']; ?></a>
        </div>
        <div class="mb-3">
            <label>Alterar PDF</label>
            <input type="file" name="arquivo" accept="application/pdf" class="form-control">
        </div>

        <button type="submit" name="editar" class="btn btn-dark w-100">Atualizar eBook</button>
    </form>
</div>
</body>
</html>
