<?php
define('BASE_PATH', $_SERVER['DOCUMENT_ROOT'] . '/loja');
define('BASE_URL',  'http://localhost/loja');

$conn = new mysqli("localhost", "root", "", "loja_ebooks");
if ($conn->connect_error) {
    die("Erro de conexão");
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
