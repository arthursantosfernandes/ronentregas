<?php
session_start();

/* ===============================
   LIMPA FLASH ANTIGO
================================ */
unset($_SESSION['msg_sucesso'], $_SESSION['msg_erro']);

/* ===============================
   TIMEZONE
================================ */
date_default_timezone_set('America/Sao_Paulo');

include "conexao.php";

/* ===============================
   DADOS DO FORMULÁRIO
================================ */
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

if ($email === '' || $senha === '') {
    header("Location: ../login.html?erro=1");
    exit;
}

/* ===============================
   BUSCA USUÁRIO
================================ */
$sql = "SELECT id, nome, email, senha FROM caminhoneiros WHERE email = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($usuario = mysqli_fetch_assoc($result)) {

    if (password_verify($senha, $usuario['senha'])) {

        session_regenerate_id(true);

        $_SESSION['logado'] = true;
        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['email'] = $usuario['email'];
        $_SESSION['ULTIMA_ATIVIDADE'] = time();

        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

        /* REGISTRA ACESSO */
        $sqlAcesso = "
            INSERT INTO acessos (caminhoneiro_id, ip, user_agent, data_acesso)
            VALUES (?, ?, ?, NOW())
        ";
        $stmtAcesso = mysqli_prepare($conn, $sqlAcesso);
        mysqli_stmt_bind_param($stmtAcesso, "iss", $usuario['id'], $ip, $userAgent);
        mysqli_stmt_execute($stmtAcesso);

        /* REGISTRA SESSÃO */
        $session_id = session_id();

        $sqlSessao = "
            INSERT INTO sessoes (usuario_id, session_id, ip, user_agent, ativa)
            VALUES (?, ?, ?, ?, 1)
        ";
        $stmtSessao = mysqli_prepare($conn, $sqlSessao);
        mysqli_stmt_bind_param(
            $stmtSessao,
            "isss",
            $usuario['id'],
            $session_id,
            $ip,
            $userAgent
        );
        mysqli_stmt_execute($stmtSessao);

        /* ATUALIZA ÚLTIMO LOGIN */
        $sqlUpdate = "UPDATE caminhoneiros SET ultimo_login = UTC_TIMESTAMP() WHERE id = ?";
        $stmtUpdate = mysqli_prepare($conn, $sqlUpdate);
        mysqli_stmt_bind_param($stmtUpdate, "i", $usuario['id']);
        mysqli_stmt_execute($stmtUpdate);

        header("Location: ../index.php");
        exit;
    }
}

/* ERRO */
$redir = $_POST["redir"] ?? "";
if ($redir === "contato") {
    header("Location: ../index.php#contato");
    exit;
}

header("Location: ../index.php");
exit;

