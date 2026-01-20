<?php
session_start();

include "conexao.php";

if (!isset($_SESSION['id'])) {
    header("Location: ../login.html");
    exit;
}

$id = $_SESSION['id'];

/* Invalida todas as sessões do usuário */
$sql = "DELETE FROM sessoes WHERE usuario_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

/* Destroi sessão atual */
session_unset();
session_destroy();

header("Location: ../login.html?logout=all");
exit;
