<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "loja_ebooks";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}