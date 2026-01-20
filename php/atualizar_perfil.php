<?php
require __DIR__ . "/proteger.php";
require __DIR__ . "/conexao.php";

/* ===============================
   DADOS DO FORMULÁRIO
================================ */
$nome = $_POST['nome'] ?? '';
$telefone = $_POST['telefone'] ?? '';
$id = $_SESSION['id'];

if ($nome === '') {
    header("Location: ../perfil.php");
    exit;
}

/* ===============================
   ATUALIZA PERFIL
================================ */
$sql = "
    UPDATE caminhoneiros 
    SET nome = ?, telefone = ?
    WHERE id = ?
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssi", $nome, $telefone, $id);
mysqli_stmt_execute($stmt);

/* ===============================
   REDIRECIONA COM SUCESSO
================================ */
header("Location: ../perfil.php?ok=1");
exit;
