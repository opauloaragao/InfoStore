<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/loja/config/app.php";

$slug = $_GET['slug'] ?? '';

$stmt = $conn->prepare("SELECT * FROM ebooks WHERE slug = ? LIMIT 1");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Produto não encontrado");
}

$ebook = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($ebook['titulo']); ?> | InfoStore</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Navbar única -->
<?php include BASE_PATH . "/includes/navbar.php"; ?>

<main class="container py-5 flex-fill">

    <div class="row g-5 align-items-center">

        <div class="col-md-5">
            <img
                src="<?= BASE_URL ?>/img/<?= htmlspecialchars($ebook['imagem']); ?>"
                class="img-fluid rounded shadow"
                alt="<?= htmlspecialchars($ebook['titulo']); ?>"
            >
        </div>

        <div class="col-md-7">
            <h1 class="fw-bold mb-3">
                <?= htmlspecialchars($ebook['titulo']); ?>
            </h1>

            <?php if (!empty($ebook['created_at'])): ?>
                <p class="text-muted mb-2">
                    Publicado em: <?= date("d/m/Y", strtotime($ebook['created_at'])); ?>
                </p>
            <?php endif; ?>

            <p class="mb-4">
                <?= nl2br(htmlspecialchars($ebook['descricao'])); ?>
            </p>

            <h3 class="text-success fw-bold mb-4">
                R$ <?= number_format($ebook['preco'], 2, ',', '.'); ?>
            </h3>

            <?php if (isset($_SESSION['cliente_id'])): ?>

    <form action="<?= BASE_URL ?>/comprar.php" method="POST">
        <input type="hidden" name="ebook_id" value="<?= $ebook['id']; ?>">
        <button type="submit" class="btn btn-outline-dark btn-lg">
            Comprar
        </button>
    </form>

<?php else: ?>

    <a href="<?= BASE_URL ?>/login.php"
       class="btn btn-outline-dark btn-lg">
        Entrar para comprar
    </a>

<?php endif; ?>

        </div>

    </div>

</main>

<!-- Footer único -->
<?php include BASE_PATH . "/includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
