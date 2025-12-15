<?php
require_once "../config/app.php";
require_once "auth-escritor.php";

$escritor_id = $_SESSION['escritor_id'];
$msg = "";

/* =========================
   CADASTRAR NOVO EBOOK
========================= */
if (isset($_POST['cadastrar'])) {

    $titulo    = trim($_POST['titulo']);
    $descricao = trim($_POST['descricao']);
    $preco     = floatval($_POST['preco']);

    // slug limpo
    $slug = strtolower(
        preg_replace('/[^a-z0-9]+/', '-', iconv('UTF-8', 'ASCII//TRANSLIT', $titulo))
    );

    if ($titulo === '' || $descricao === '' || $preco <= 0) {
        $msg = "Preencha todos os campos corretamente.";
    }
    elseif (!isset($_FILES['imagem'], $_FILES['arquivo'])) {
        $msg = "Selecione a imagem e o arquivo PDF do eBook.";
    }
    else {

        /* =========================
           UPLOAD DA IMAGEM
        ========================= */
        $imgExt = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        $allowedImg = ['jpg','jpeg','png','webp'];

        if (!in_array($imgExt, $allowedImg)) {
            $msg = "Formato de imagem inválido.";
        } else {

            $img_nome = time() . "_img." . $imgExt;
            move_uploaded_file(
                $_FILES['imagem']['tmp_name'],
                BASE_PATH . "/img/" . $img_nome
            );
        }

        /* =========================
           UPLOAD DO PDF (CORRIGIDO)
        ========================= */
        if (empty($msg)) {

            $pdfExt = strtolower(pathinfo($_FILES['arquivo']['name'], PATHINFO_EXTENSION));

            if ($pdfExt !== 'pdf') {
                $msg = "O arquivo deve ser PDF.";
            } else {

                // limpa nome do arquivo
                $nomeOriginal = pathinfo($_FILES['arquivo']['name'], PATHINFO_FILENAME);
                $nomeLimpo = preg_replace('/[^a-zA-Z0-9_-]/', '_', $nomeOriginal);

                // nome FINAL salvo no banco
                $pdf_nome = time() . "_" . $nomeLimpo . ".pdf";

                move_uploaded_file(
                    $_FILES['arquivo']['tmp_name'],
                    BASE_PATH . "/uploads/ebooks/" . $pdf_nome
                );
            }
        }

        /* =========================
           INSERIR NO BANCO
        ========================= */
        if (empty($msg)) {

            $stmt = $conn->prepare("
                INSERT INTO ebooks
                (titulo, slug, descricao, preco, imagem, arquivo, created_at, escritor_id)
                VALUES (?, ?, ?, ?, ?, ?, NOW(), ?)
            ");

            $stmt->bind_param(
    "sssdssi",
    $titulo,
    $slug,
    $descricao,
    $preco,
    $img_nome,
    $pdf_nome,
    $escritor_id
);

            

            $stmt->execute();
            $msg = "Ebook cadastrado com sucesso!";
        }
    }
}

/* =========================
   LISTAR EBOOKS DO ESCRITOR
========================= */
$stmt = $conn->prepare("
    SELECT *
    FROM ebooks
    WHERE escritor_id = ?
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $escritor_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Painel do Escritor | InfoStore</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">

<style>
.card-ebook { transition: transform 0.2s; }
.card-ebook:hover { transform: scale(1.03); }
</style>
</head>

<body class="d-flex flex-column min-vh-100">

<!-- Navbar do escritor -->
<?php include BASE_PATH . "/includes/navbar-escritor.php"; ?>

<main class="container flex-fill py-5">

    <h2 class="mb-4">
        Olá, <?= htmlspecialchars($_SESSION['escritor_nome']); ?>
    </h2>

    <?php if ($msg): ?>
        <div class="alert <?= str_contains($msg, 'sucesso') ? 'alert-success' : 'alert-danger' ?>">
            <?= htmlspecialchars($msg); ?>
        </div>
    <?php endif; ?>

    <!-- FORMULÁRIO -->
    <div class="card mb-5 shadow-sm">
        <div class="card-header bg-dark text-light">
            Cadastrar Novo eBook
        </div>

        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">

                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" name="titulo" class="form-control" placeholder="Título" required>
                    </div>
                    <div class="col-md-6">
                        <input type="number" step="0.01" name="preco" class="form-control" placeholder="Preço R$" required>
                    </div>
                </div>

                <div class="my-3">
                    <textarea name="descricao" class="form-control" rows="3" placeholder="Descrição" required></textarea>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <input type="file" name="imagem" accept="image/*" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <input type="file" name="arquivo" accept="application/pdf" class="form-control" required>
                    </div>
                </div>

                <button type="submit" name="cadastrar" class="btn btn-dark w-100">
                    Cadastrar eBook
                </button>
            </form>
        </div>
    </div>

    <!-- LISTA -->
    <h4>Meus eBooks</h4>

    <div class="row g-4">
        <?php while ($ebook = $result->fetch_assoc()): ?>
            <div class="col-md-4">
                <div class="card shadow-sm card-ebook h-100">
                    <img src="<?= BASE_URL ?>/img/<?= htmlspecialchars($ebook['imagem']); ?>"
                         class="card-img-top"
                         alt="<?= htmlspecialchars($ebook['titulo']); ?>">

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($ebook['titulo']); ?></h5>
                        <p class="card-text">
                            R$ <?= number_format($ebook['preco'], 2, ',', '.'); ?>
                        </p>

                        <div class="mt-auto">
                            <a href="editar-ebook.php?id=<?= $ebook['id']; ?>"
                               class="btn btn-sm btn-primary w-100 mb-2">Editar</a>

                            <a href="excluir-ebook.php?id=<?= $ebook['id']; ?>"
                               class="btn btn-sm btn-danger w-100"
                               onclick="return confirm('Deseja realmente excluir?');">
                                Excluir
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

</main>

<footer class="bg-dark text-light text-center py-3 mt-5">
    <p class="mb-0">© 2025 InfoStore - Todos os direitos reservados.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
