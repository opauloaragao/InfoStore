<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/loja/config/app.php";
require_once BASE_PATH . "/auth-cliente.php";

$clienteId = $_SESSION['cliente_id'];

$stmt = $conn->prepare(
    "SELECT 
        p.id AS pedido_id,
        e.id AS ebook_id,
        e.*
     FROM pedidos p
     JOIN ebooks e ON p.ebook_id = e.id
     WHERE p.cliente_id = ?
     ORDER BY p.id DESC"
);
$stmt->bind_param("i", $clienteId);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Meus Pedidos | InfoStore</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>

<body class="d-flex flex-column min-vh-100">

<?php include BASE_PATH . "/includes/navbar.php"; ?>

<main class="container flex-fill py-5">

    <h2 class="fw-bold mb-4">Meus Pedidos</h2>

    <?php if ($result->num_rows === 0): ?>

        <div class="alert alert-info">
            Você ainda não comprou nenhum eBook.
        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php while ($pedido = $result->fetch_assoc()): ?>

                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">

                        <img
                            src="<?= BASE_URL ?>/img/<?= htmlspecialchars($pedido['imagem']); ?>"
                            class="card-img-top"
                            alt="<?= htmlspecialchars($pedido['titulo']); ?>">

                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title">
                                <?= htmlspecialchars($pedido['titulo']); ?>
                            </h5>

                            <p class="fw-bold">
                                R$ <?= number_format($pedido['preco'], 2, ',', '.'); ?>
                            </p>

                            <a href="<?= BASE_URL ?>/download.php?id=<?= $pedido['pedido_id']; ?>"
   class="btn btn-success">
   Baixar PDF
</a>


                        </div>
                    </div>
                </div>

            <?php endwhile; ?>

        </div>

    <?php endif; ?>

</main>

<?php include BASE_PATH . "/includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
