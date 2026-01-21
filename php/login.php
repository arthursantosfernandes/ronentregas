<?php
session_start();
unset($_SESSION['msg_sucesso'], $_SESSION['msg_erro']);

date_default_timezone_set('America/Sao_Paulo');
require __DIR__ . "/conexao.php";

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';
$redir = trim($_POST['redir'] ?? '');

if ($email === '' || $senha === '') {
    $q = $redir !== '' ? '&redir=' . urlencode($redir) : '';
    header("Location: ../login.html?erro=1{$q}");
    exit;
}

$sql = "SELECT id, nome, email, senha FROM caminhoneiros WHERE email = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($usuario = mysqli_fetch_assoc($result)) {
    if (password_verify($senha, $usuario['senha'])) {

        session_regenerate_id(true);

        $_SESSION['logado'] = true;
        $_SESSION['id'] = (int)$usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['email'] = $usuario['email'];
        $_SESSION['ULTIMA_ATIVIDADE'] = time();

        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

        // registra acesso
        $sqlAcesso = "INSERT INTO acessos (caminhoneiro_id, ip, user_agent, data_acesso) VALUES (?, ?, ?, NOW())";
        $stmtAcesso = mysqli_prepare($conn, $sqlAcesso);
        mysqli_stmt_bind_param($stmtAcesso, "iss", $_SESSION['id'], $ip, $userAgent);
        mysqli_stmt_execute($stmtAcesso);

        // registra sessão
        $session_id = session_id();
        $sqlSessao = "INSERT INTO sessoes (usuario_id, session_id, ip, user_agent, ativa) VALUES (?, ?, ?, ?, 1)";
        $stmtSessao = mysqli_prepare($conn, $sqlSessao);
        mysqli_stmt_bind_param($stmtSessao, "isss", $_SESSION['id'], $session_id, $ip, $userAgent);
        mysqli_stmt_execute($stmtSessao);

        // atualiza último login
        $sqlUpdate = "UPDATE caminhoneiros SET ultimo_login = UTC_TIMESTAMP() WHERE id = ?";
        $stmtUpdate = mysqli_prepare($conn, $sqlUpdate);
        mysqli_stmt_bind_param($stmtUpdate, "i", $_SESSION['id']);
        mysqli_stmt_execute($stmtUpdate);

        // redireciona
        if ($redir === "contato") {
            header("Location: ../index.php#contato");
            exit;
        }

        header("Location: ../index.php");
        exit;
    }
}

// falhou
$q = $redir !== '' ? '&redir=' . urlencode($redir) : '';
header("Location: ../login.html?erro=1{$q}");
exit;
