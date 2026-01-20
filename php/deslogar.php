<?php
session_start();

/* ===============================
   ENCERRA SESSÃO NO BANCO
================================ */
if (isset($_SESSION['id'])) {
    include "conexao.php";

    $session_id = session_id();

    $sql = "UPDATE sessoes SET ativa = 0 WHERE session_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $session_id);
    mysqli_stmt_execute($stmt);
}

/* ===============================
   LIMPA SESSÃO
================================ */
$_SESSION = [];

/* REMOVE COOKIE DA SESSÃO */
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

/* DESTROI A SESSÃO */
session_destroy();

/* VOLTA PARA A HOME */
header("Location: ../index.php");
exit;
