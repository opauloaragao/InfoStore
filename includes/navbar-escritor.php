<?php
// navbar-escritor.php
require_once $_SERVER['DOCUMENT_ROOT'] . "/loja/config/app.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Garante que o escritor esteja logado
if (!isset($_SESSION['escritor_id'])) {
    header("Location: " . BASE_URL . "/escritor/login-escritor.php");
    exit;
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <!-- Logo + Nome da loja -->
        <a class="navbar-brand fw-bold d-flex align-items-center" href="<?= BASE_URL ?>/index.php">
            <img src="<?= BASE_URL ?>/img/logo.png" class="logo-navbar me-2" alt="logo">
            InfoStore
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/index.php" class="nav-link">Início</a>
                </li>
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>/produtos.php" class="nav-link">eBooks</a>
                </li>

                <!-- Escritor logado -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                        <img src="<?= BASE_URL ?>/img/avatar2.png" class="rounded-circle me-2 avatar-navbar" alt="avatar">
                        <?= htmlspecialchars($_SESSION['escritor_nome']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item text-danger" href="<?= BASE_URL ?>/logout-escritor.php">
                                Sair
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</nav>
