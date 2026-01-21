<?php
require __DIR__ . "/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit;
}

$nome = trim($_POST['nome'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email = trim($_POST['email'] ?? '');
$mensagem = trim($_POST['mensagem'] ?? '');

if ($nome === '' || $telefone === '' || $email === '') {
    header("Location: ../index.php?sucesso=0");
    exit;
}

$sql = "INSERT INTO contatos (nome, telefone, email, mensagem) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $nome, $telefone, $email, $mensagem);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../index.php?sucesso=1");
    exit;
}

header("Location: ../index.php?sucesso=0");
exit;
