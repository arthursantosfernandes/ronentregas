<?php
session_start();
require __DIR__ . "/proteger.php";
require_once __DIR__ . "/conexao.php";

/* ===============================
   Proteção de acesso
================================ */
if (!isset($_SESSION['id'])) {
    header("Location: ../login.html");
    exit;
}

/* ===============================
   Aceita apenas POST
================================ */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../dashboard.php");
    exit;
}

$id = $_SESSION['id'];
$nova = trim($_POST['nova_senha'] ?? '');
$confirmar = trim($_POST['confirmar_senha'] ?? '');

/* ===============================
   Validações
================================ */
if ($nova === '' || $confirmar === '') {
    header("Location: ../alterar_senha.php?erro=campos");
    exit;
}

if ($nova !== $confirmar) {
    header("Location: ../alterar_senha.php?erro=senha");
    exit;
}

/* ===============================
   Atualiza senha
================================ */
$hash = password_hash($nova, PASSWORD_DEFAULT);

$sql = "UPDATE caminhoneiros SET senha = ? WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    header("Location: ../alterar_senha.php?erro=erro");
    exit;
}

mysqli_stmt_bind_param($stmt, "si", $hash, $id);
mysqli_stmt_execute($stmt);

/* ===============================
   Redireciona com sucesso
================================ */
header("Location: ../dashboard.php?status=senha_ok");
exit;
