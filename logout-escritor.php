<?php
require_once $_SERVER['DOCUMENT_ROOT'] . "/loja/config/app.php";
session_start();

unset($_SESSION['escritor_id']);
unset($_SESSION['escritor_nome']);

session_destroy();

header("Location: " . BASE_URL . "/index.php");
exit;
