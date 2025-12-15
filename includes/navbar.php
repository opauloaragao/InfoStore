<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">

        <a class="navbar-brand fw-bold d-flex align-items-center" href="<?= BASE_URL ?>/index.php">
    <img src="<?= BASE_URL ?>/img/logo.png" class="logo-navbar" alt="logo">
    <span class="brand-text ms-2">InfoStore</span>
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

                <?php if (isset($_SESSION['cliente_id'])): ?>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>/meus-pedidos.php" class="nav-link">Meus Pedidos</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center"
                           href="#" role="button" data-bs-toggle="dropdown">

                            <img src="<?= BASE_URL ?>/img/avatar2.png"
                                 class="rounded-circle avatar-navbar me-2"
                                 alt="avatar">

                            <?= htmlspecialchars($_SESSION['cliente_nome'] ?? 'Cliente'); ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item text-danger" href="<?= BASE_URL ?>/logout-cliente.php">
                                    Sair
                                </a>
                            </li>
                        </ul>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>/login.php" class="nav-link">Entrar</a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>/registro.php" class="nav-link">Criar conta</a>
                    </li>

                    <li class="nav-item">
                        <a href="<?= BASE_URL ?>/escritor/login-escritor.php" class="nav-link">Sou Escritor</a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>
