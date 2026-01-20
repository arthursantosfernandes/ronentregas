<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../dashboard.php");
    exit;
}



session_start();
include "conexao.php";

if (!isset($_SESSION['id'])) {
    header("Location: /ron-entregas/login.html");
    exit;
}

$id = $_SESSION['id'];

$nome = $_POST['nome'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$tipo = $_POST['tipo_caminhao'] ?? '';

if ($nome === '') {
    header("Location: /ron-entregas/perfil.php?erro=campos");
    exit;
}

$sql = "UPDATE caminhoneiros 
        SET nome = ?, telefone = ?, tipo_caminhao = ?
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssi", $nome, $telefone, $tipo, $id);
mysqli_stmt_execute($stmt);

header("Location: /ron-entregas/dashboard.php?status=perfil_ok");
exit;
