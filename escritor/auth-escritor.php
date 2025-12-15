<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['escritor_id'])) {
    header("Location: login-escritor.php");
    exit;
}
