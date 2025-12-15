<?php
include "../config.php";
include "auth-escritor.php"; // garante que apenas escritores logados acessem

$escritor_id = $_SESSION['escritor_id'];
$msg = "";

if(isset($_POST['cadastrar'])) {

    $titulo = trim($_POST['titulo']);
    $slug = strtolower(str_replace(' ', '-', preg_replace("/[^a-zA-Z0-9\s]/", "", $titulo)));
    $descricao = trim($_POST['descricao']);
    $preco = floatval($_POST['preco']);

    // validação básica
    if(empty($titulo) || empty($descricao) || $preco <= 0) {
        $msg = "Preencha todos os campos corretamente.";
    } else if(!isset($_FILES['imagem']) || !isset($_FILES['arquivo'])) {
        $msg = "Selecione a imagem e o arquivo PDF do eBook.";
    } else {
        // Upload da imagem
        $img_nome = time() . "_" . basename($_FILES['imagem']['name']);
        $img_tmp  = $_FILES['imagem']['tmp_name'];
        $img_ext  = strtolower(pathinfo($img_nome, PATHINFO_EXTENSION));
        $allowed_img = ['jpg','jpeg','png','webp'];

        if(!in_array($img_ext, $allowed_img)) {
            $msg = "Formato de imagem inválido. Use jpg, jpeg, png ou webp.";
        } else {
            move_uploaded_file($img_tmp, "../img/".$img_nome);
        }

        // Upload do PDF
        $pdf_nome = time() . "_" . basename($_FILES['arquivo']['name']);
        $pdf_tmp  = $_FILES['arquivo']['tmp_name'];
        $pdf_ext  = strtolower(pathinfo($pdf_nome, PATHINFO_EXTENSION));

        if($pdf_ext != "pdf") {
            $msg = "O arquivo deve ser PDF.";
        } else {
            move_uploaded_file($pdf_tmp, "../uploads/ebooks/".$pdf_nome);
        }

        // Inserir no banco
        if(empty($msg)) {
            $stmt = $conn->prepare("
                INSERT INTO ebooks (titulo, slug, descricao, preco, imagem, arquivo, created_at, escritor_id)
                VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)
            ");
            $stmt->bind_param("sssdsdi", $titulo, $slug, $descricao, $preco, $img_nome, $pdf_nome, $escritor_id);
            $stmt->execute();

            $msg = "Ebook cadastrado com sucesso!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastrar eBook | Painel Escritor</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container py-5">
    <h2 class="mb-4">Cadastrar Novo eBook</h2>

    <?php if($msg) echo "<div class='alert ".(strpos($msg,'sucesso')!==false?'alert-success':'alert-danger')."'>$msg</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Título</label>
            <input type="text" name="titulo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Descrição</label>
            <textarea name="descricao" class="form-control" rows="5" required></textarea>
        </div>

        <div class="mb-3">
            <label>Preço (R$)</label>
            <input type="number" step="0.01" name="preco" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Imagem do eBook (jpg, jpeg, png, webp)</label>
            <input type="file" name="imagem" accept="image/*" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Arquivo PDF</label>
            <input type="file" name="arquivo" accept="application/pdf" class="form-control" required>
        </div>

        <button type="submit" name="cadastrar" class="btn btn-dark w-100">Cadastrar eBook</button>
    </form>
</div>

</body>
</html>
