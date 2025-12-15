<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/loja/config/app.php";
require_once BASE_PATH . "/auth-cliente.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Produto inválido.");
}

$stmt = $conn->prepare("SELECT * FROM ebooks WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$ebook = $stmt->get_result()->fetch_assoc();

if (!$ebook) {
    die("Produto não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Compra | InfoStore</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>

<body class="d-flex flex-column min-vh-100 bg-light">

<!-- Navbar -->
<?php include BASE_PATH . "/includes/navbar.php"; ?>

<main class="container flex-fill py-5">

    <h2 class="fw-bold mb-4 text-center">Finalizar Compra</h2>

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow border-0 rounded-4">
                <div class="card-body p-4">

                    <!-- PRODUTO -->
                    <div class="row align-items-center mb-4">
                        <div class="col-md-4 text-center">
                            <img
                                src="<?= BASE_URL ?>/img/<?= htmlspecialchars($ebook['imagem']); ?>"
                                class="img-fluid rounded"
                                alt="<?= htmlspecialchars($ebook['titulo']); ?>">
                        </div>

                        <div class="col-md-8">
                            <h4 class="fw-bold">
                                <?= htmlspecialchars($ebook['titulo']); ?>
                            </h4>

                            <p class="text-muted mb-1">
                                Produto digital (PDF)
                            </p>

                            <h5 class="text-success fw-bold">
                                R$ <?= number_format($ebook['preco'], 2, ',', '.'); ?>
                            </h5>
                        </div>
                    </div>

                    <hr>

                    <!-- DADOS DO CLIENTE -->
                    <h5 class="fw-bold mb-3">Dados do comprador</h5>

                    <p class="mb-1">
                        <strong>Nome:</strong>
                        <?= htmlspecialchars($_SESSION['cliente_nome']); ?>
                    </p>

                    <p class="mb-4">
                        <strong>ID do cliente:</strong>
                        <?= $_SESSION['cliente_id']; ?>
                    </p>

                    <!-- FINALIZAR -->
                    <form method="POST" action="<?= BASE_URL ?>/finalizar-pedido.php">
                        <input type="hidden" name="ebook_id" value="<?= $ebook['id']; ?>">

                        <button type="submit" class="btn btn-success btn-lg w-100">
                            Finalizar compra
                        </button>
                    </form>

                    <p class="text-center text-muted mt-3 small">
                        🔒 Pagamento seguro • Acesso imediato após confirmação
                    </p>

                </div>
            </div>

        </div>
    </div>

</main>

<!-- Footer -->
<?php include BASE_PATH . "/includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
