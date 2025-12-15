<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/loja/config/app.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$msg = "";

if (isset($_POST['cadastrar'])) {

    $nome   = trim($_POST['nome']);
    $email  = trim($_POST['email']);
    $senha  = trim($_POST['senha']);
    $confirmar = trim($_POST['confirmar_senha']);

    if ($nome === '' || $email === '' || $senha === '' || $confirmar === '') {
        $msg = "Preencha todos os campos.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Email inválido.";
    }
    elseif ($senha !== $confirmar) {
        $msg = "As senhas não coincidem.";
    }
    else {

        $stmt = $conn->prepare("SELECT id FROM escritores WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {
            $msg = "Email já cadastrado.";
        } else {

            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO escritores (nome, email, senha, created_at)
                VALUES (?, ?, ?, NOW())
            ");
            $stmt->bind_param("sss", $nome, $email, $senhaHash);
            $stmt->execute();

            $_SESSION['escritor_id']   = $conn->insert_id;
            $_SESSION['escritor_nome'] = $nome;

            header("Location: admin-escritor.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro Escritor | InfoStore</title>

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
                    <h3>Cadastro de Escritor</h3>
                </div>

                <div class="card-body">
                    <?php if ($msg): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($msg); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label>Nome</label>
                            <input type="text" name="nome" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Senha</label>
                            <input type="password" name="senha" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Confirmar Senha</label>
                            <input type="password" name="confirmar_senha" class="form-control" required>
                        </div>

                        <button type="submit" name="cadastrar" class="btn btn-dark w-100">
                            Cadastrar
                        </button>
                    </form>

                    <p class="mt-3 text-center">
                        Já tem conta?
                        <a href="login-escritor.php">Faça login</a>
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
