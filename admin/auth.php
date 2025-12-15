<?php
session_start();
include "../config.php";

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

$stmt = $conn->prepare("SELECT * FROM admins WHERE usuario = ?");
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if ($admin && password_verify($senha, $admin['senha'])) {
    $_SESSION['admin'] = $admin['id'];
    header("Location: dashboard.php");
} else {
    echo "Login inválido";
}
