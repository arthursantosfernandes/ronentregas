<?php
session_start();

include __DIR__ . "/php/conexao.php";

/* ===============================
   CONTROLE DE SESSÃO
================================ */
$tempo_max = 1800;

if (!isset($_SESSION['id'])) {
    header("Location: /ron-entregas/login.html");
    exit;
}

if (
    isset($_SESSION['ULTIMA_ATIVIDADE']) &&
    (time() - $_SESSION['ULTIMA_ATIVIDADE']) > $tempo_max
) {
    session_unset();
    session_destroy();
    header("Location: /ron-entregas/login.html?expirado=1");
    exit;
}

$_SESSION['ULTIMA_ATIVIDADE'] = time();

/* ===============================
   PROCESSA ALTERAÇÃO DE SENHA
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nova = $_POST['nova_senha'] ?? '';
    $confirmar = $_POST['confirmar_senha'] ?? '';

    if ($nova === '' || $confirmar === '') {
        $_SESSION['msg_erro'] = "Preencha todos os campos.";
        header("Location: alterar_senha.php");
        exit;
    }

    if ($nova !== $confirmar) {
        $_SESSION['msg_erro'] = "As senhas não coincidem.";
        header("Location: alterar_senha.php");
        exit;
    }

    if (strlen($nova) < 6) {
        $_SESSION['msg_erro'] = "A senha deve ter no mínimo 6 caracteres.";
        header("Location: alterar_senha.php");
        exit;
    }

    $hash = password_hash($nova, PASSWORD_DEFAULT);
    $id = $_SESSION['id'];

    $sql = "UPDATE caminhoneiros SET senha = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $hash, $id);
    mysqli_stmt_execute($stmt);

    $_SESSION['msg_sucesso'] = "Senha alterada com sucesso.";
    header("Location: alterar_senha.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Alterar Senha - Ron Entregas</title>

<!-- CSS DO DASHBOARD -->
<link rel="stylesheet" href="css/dashboard.css">

<!-- CSS DO FORM -->
<link rel="stylesheet" href="css/form-dashboard.css">
</head>
<body>

<div class="dashboard">

<!-- SIDEBAR -->
<aside class="sidebar">
    <h2 class="logo">Ron Entregas</h2>

    <nav>
        <a href="/ron-entregas/dashboard.php">Dashboard</a>
        <a href="/ron-entregas/perfil.php">Perfil</a>
        <a class="active" href="/ron-entregas/alterar_senha.php">Alterar Senha</a>
        <a href="/ron-entregas/php/logout.php" class="logout">Sair</a>
    </nav>
</aside>

<!-- CONTEÚDO -->
<main class="main">

<header class="topbar">
    🔒 Alterar Senha
</header>

<div class="content">

    <div class="card-form">

        <h3>Crie uma nova senha</h3>
        <p class="sub">Use uma senha forte para manter sua conta segura</p>

        <!-- MENSAGENS -->
        <?php if (isset($_SESSION['msg_erro'])): ?>
            <div class="alert erro"><?= $_SESSION['msg_erro']; ?></div>
            <?php unset($_SESSION['msg_erro']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['msg_sucesso'])): ?>
            <div class="alert sucesso"><?= $_SESSION['msg_sucesso']; ?></div>
            <?php unset($_SESSION['msg_sucesso']); ?>
        <?php endif; ?>

        <form method="POST">

          <div class="input-group">
    <label>Nova senha</label>
    <div class="senha-box">
        <input type="password" id="nova_senha" name="nova_senha" required>
        <span class="toggle" onclick="toggleSenha('nova_senha', this)">
            
        </span>
    </div>
</div>

<div class="input-group">
    <label>Confirmar nova senha</label>
    <div class="senha-box">
        <input type="password" id="confirmar_senha" name="confirmar_senha" required>
        <span class="toggle" onclick="toggleSenha('confirmar_senha', this)"></span>
    </div>
</div>


            <button type="submit" class="btn">Salvar nova senha</button>

        </form>

    </div>

</div>

</main>
</div>

<script src="/ron-entregas/js/alterar_senha.js"></script>

</body>
</html>
