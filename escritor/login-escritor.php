<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/loja/config/app.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$msg = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    if ($email === '' || $senha === '') {
        $msg = "Preencha todos os campos.";
    } else {

        $stmt = $conn->prepare("SELECT * FROM escritores WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $escritor = $result->fetch_assoc();

            if (password_verify($senha, $escritor['senha'])) {
                $_SESSION['escritor_id']   = $escritor['id'];
                $_SESSION['escritor_nome'] = $escritor['nome'];

                header("Location: admin-escritor.php");
                exit;
            } else {
                $msg = "Senha incorreta.";
            }
        } else {
            $msg = "Email não encontrado.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Escritor | InfoStore</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<?php include BASE_PATH . "/includes/navbar-escritor-publico.php"; ?>


<main class="container flex-fill py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-light text-center">
                    <h3>Login do Escritor</h3>
                </div>

                <div class="card-body">
                    <?php if ($msg): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($msg); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Senha</label>
                            <input type="password" name="senha" class="form-control" required>
                        </div>

                        <button type="submit" name="login" class="btn btn-dark w-100">
                            Entrar
                        </button>
                    </form>

                    <p class="mt-3 text-center">
                        Ainda não tem conta?
                        <a href="cadastro-escritor.php">Cadastre-se</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="bg-dark text-light text-center py-3">
    <p class="mb-0">© 2025 InfoStore</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
