<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cliente_id'])) {
    header("Location: " . BASE_URL . "/login.php");
    exit;
}
