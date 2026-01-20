<?php
session_start();

require __DIR__ . "/php/proteger.php";
require __DIR__ . "/php/validar_sessao.php";

/* ===============================
   TIMEZONE
================================ */
date_default_timezone_set('America/Sao_Paulo');

/* ===============================
   PROTEÇÃO DE LOGIN
================================ */
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: /ron-entregas/login.html");
    exit;
}

/* ===============================
   CONTROLE DE SESSÃO (30 MIN)
================================ */
$tempo_max = 1800;

if (isset($_SESSION['ULTIMA_ATIVIDADE']) &&
    (time() - $_SESSION['ULTIMA_ATIVIDADE']) > $tempo_max) {

    session_unset();
    session_destroy();
    header("Location: /ron-entregas/login.html?expirado=1");
    exit;
}

$_SESSION['ULTIMA_ATIVIDADE'] = time();

/* ===============================
   CONEXÃO
================================ */
include __DIR__ . "/php/conexao.php";

$id = $_SESSION['id'];

/* ===============================
   BUSCA DADOS DO USUÁRIO
================================ */
$sql = "SELECT nome, email, telefone, tipo_caminhao, ultimo_login
        FROM caminhoneiros
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($result);

if (!$usuario) {
    session_destroy();
    header("Location: /ron-entregas/login.html");
    exit;
}

/* ===============================
   ÚLTIMOS ACESSOS
================================ */
$sqlAcessos = "
    SELECT ip, data_acesso
    FROM acessos
    WHERE caminhoneiro_id = ?
    ORDER BY data_acesso DESC
    LIMIT 5
";

$stmtA = mysqli_prepare($conn, $sqlAcessos);
mysqli_stmt_bind_param($stmtA, "i", $id);
mysqli_stmt_execute($stmtA);
$resultA = mysqli_stmt_get_result($stmtA);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Dashboard - Ron Entregas</title>
<link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

<div class="dashboard">

<aside class="sidebar">
    <h2 class="logo">Ron Entregas</h2>

    <nav>
        <a class="active" href="/ron-entregas/dashboard.php">Dashboard</a>
        <a href="/ron-entregas/perfil.php">Perfil</a>
        <a href="/ron-entregas/alterar_senha.php">Alterar Senha</a>

        <a href="php/deslogar.php">Sair</a>


        <a href="/ron-entregas/php/encerrar_sessao.php"
           onclick="return confirm('Tem certeza que deseja encerrar esta sessão?')">
           Encerrar sessão
        </a>

        <a href="/ron-entregas/php/encerrar_todas_sessoes.php"
           onclick="return confirm('Deseja encerrar todas as sessões ativas?')">
           Encerrar todas as sessões
        </a>
    </nav>
</aside>

<main class="main">

<header class="topbar">
    Bem-vindo, <strong><?= htmlspecialchars($usuario['nome']) ?></strong> 👋
</header>

<section class="cards">

<div class="card">
    <h3>Email</h3>
    <p><?= htmlspecialchars($usuario['email']) ?></p>
</div>

<div class="card">
    <h3>Telefone</h3>
    <p><?= htmlspecialchars($usuario['telefone']) ?></p>
</div>

<div class="card">
    <h3>Tipo de Caminhão</h3>
    <p><?= htmlspecialchars($usuario['tipo_caminhao']) ?></p>
</div>

<div class="card">
    <h3>Último acesso</h3>
    <p>
        <?php
        if ($usuario['ultimo_login']) {
            $dt = new DateTime($usuario['ultimo_login'], new DateTimeZone('UTC'));
            $dt->setTimezone(new DateTimeZone('America/Sao_Paulo'));
            echo $dt->format('d/m/Y H:i');
        } else {
            echo 'Primeiro acesso';
        }
        ?>
    </p>
</div>

<div class="card">
    <h3>Últimos acessos</h3>

    <?php if (mysqli_num_rows($resultA) > 0): ?>
        <ul style="list-style:none; padding:0; font-size:14px;">
            <?php while ($acesso = mysqli_fetch_assoc($resultA)): ?>
                <li style="margin-bottom:8px;">
                    📅 <?= date('d/m/Y H:i', strtotime($acesso['data_acesso'])) ?><br>
                    🌐 IP: <?= htmlspecialchars($acesso['ip'] ?? '') ?>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>Nenhum acesso registrado</p>
    <?php endif; ?>
</div>

</section>
</main>
</div>

</body>
</html>
