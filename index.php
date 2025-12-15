<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/loja/config/app.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$result = $conn->query("
    SELECT *
    FROM ebooks
    ORDER BY id DESC
    LIMIT 3
");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InfoStore | Loja de eBooks</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Navbar única -->
<?php include $_SERVER['DOCUMENT_ROOT'] . "/loja/includes/navbar.php"; ?>

<main class="flex-fill">

    <!-- Hero -->
    <section class="text-center bg-light py-5">
        <div class="container">
            <h1 class="fw-bold mb-3">Bem-vindo à InfoStore!</h1>
            <p class="lead mb-4">
                Sua loja de eBooks de todos os temas — aprenda, cresça e se inspire!
            </p>
            <a href="#destaques" class="btn btn-dark btn-lg">Ver eBooks</a>
        </div>
    </section>

    <!-- Destaques -->
    <section id="destaques" class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-4">Mais Recentes</h2>

            <div class="row g-4">
                <?php while ($ebook = $result->fetch_assoc()): ?>
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <img
                                src="/loja/img/<?= htmlspecialchars($ebook['imagem']); ?>"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($ebook['titulo']); ?>"
                            >

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    <?= htmlspecialchars($ebook['titulo']); ?>
                                </h5>

                                <p class="card-text">
                                    <?= substr(htmlspecialchars($ebook['descricao']), 0, 100); ?>...
                                </p>

                                <p class="fw-bold">
                                    R$ <?= number_format($ebook['preco'], 2, ',', '.'); ?>
                                </p>

                                <a href="/loja/produto.php?slug=<?= $ebook['slug']; ?>"
                                   class="btn btn-dark mt-auto">
                                    Mais Detalhes
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

</main>

<footer class="bg-dark text-light text-center py-3">
    <p class="mb-0">© 2025 InfoStore - Todos os direitos reservados.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
