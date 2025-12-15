<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/loja/config/app.php";

/* Lista todos os ebooks */
$result = $conn->query("
    SELECT *
    FROM ebooks
    ORDER BY titulo ASC
");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todos os eBooks | InfoStore</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Navbar única -->
<?php include BASE_PATH . "/includes/navbar.php"; ?>

<main class="container py-5 flex-fill">

    <h1 class="text-center fw-bold mb-4">Todos os eBooks</h1>

    <div class="row g-4">
        <?php while ($ebook = $result->fetch_assoc()): ?>
            <div class="col-md-3">
                <div class="card h-100 shadow-sm">
                    <img
                        src="<?= BASE_URL ?>/img/<?= htmlspecialchars($ebook['imagem']); ?>"
                        class="card-img-top"
                        alt="<?= htmlspecialchars($ebook['titulo']); ?>"
                    >

                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title">
                            <?= htmlspecialchars($ebook['titulo']); ?>
                        </h6>

                        <p class="card-text small">
                            <?= substr(htmlspecialchars($ebook['descricao']), 0, 80); ?>...
                        </p>

                        <p class="fw-bold mt-auto">
                            R$ <?= number_format($ebook['preco'], 2, ',', '.'); ?>
                        </p>

                        <a href="<?= BASE_URL ?>/produto.php?slug=<?= $ebook['slug']; ?>"
                           class="btn btn-dark btn-sm">
                            Mais detalhes
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

</main>

<!-- Footer único -->
<?php include BASE_PATH . "/includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
