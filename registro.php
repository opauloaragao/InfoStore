<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/loja/config/app.php";

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome  = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($nome && $email && $senha) {

        // Verifica se email já existe
        $check = $conn->prepare("SELECT id FROM clientes WHERE email = ? LIMIT 1");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $erro = "Este e-mail já está cadastrado.";
        } else {

            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO clientes (nome, email, senha) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("sss", $nome, $email, $senhaHash);
            $stmt->execute();

            header("Location: " . BASE_URL . "/login.php");
            exit;
        }

    } else {
        $erro = "Preencha todos os campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Criar Conta | InfoStore</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>

<body class="bg-light d-flex flex-column min-vh-100">

<!-- Navbar -->
<?php include BASE_PATH . "/includes/navbar.php"; ?>

<main class="container flex-fill">

    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">

            <div class="card shadow-lg border-0 rounded-4 mt-5">
                <div class="card-body p-4">

                    <h3 class="text-center fw-bold mb-4">
                        Criar conta
                    </h3>

                    <?php if ($erro): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($erro); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Nome</label>
                            <input type="text" name="nome" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">E-mail</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Senha</label>
                            <input type="password" name="senha" class="form-control" required>
                        </div>

                        <button class="btn btn-dark w-100">
                            Criar conta
                        </button>

                    </form>

                    <p class="text-center mt-3 mb-0">
                        Já tem conta?
                        <a href="<?= BASE_URL ?>/login.php">
                            Entrar
                        </a>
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
