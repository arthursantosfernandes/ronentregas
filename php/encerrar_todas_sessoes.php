<?php
require __DIR__ . "/proteger.php";
require __DIR__ . "/csrf.php";
require __DIR__ . "/conexao.php";

validar_csrf();

$id = $_SESSION['id'];

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM sessoes WHERE usuario_id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

session_destroy();
header("Location: /ron-entregas/login.html");
exit;
