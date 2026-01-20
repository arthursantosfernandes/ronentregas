<?php
require __DIR__ . "/php/proteger.php";
require __DIR__ . "/php/conexao.php";

$id = $_SESSION['id'];

$sql = "SELECT nome, email, telefone FROM caminhoneiros WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($result);

// GARANTIA CONTRA ERRO
$nome = $usuario['nome'] ?? '';
$email = $usuario['email'] ?? '';
$telefone = $usuario['telefone'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Meu Perfil - Ron Entregas</title>

<link rel="stylesheet" href="css/dashboard.css">
<link rel="stylesheet" href="css/form-dashboard.css">
</head>
<body>

<div class="dashboard">

<!-- SIDEBAR -->
<aside class="sidebar">
    <h2 class="logo">Ron Entregas</h2>

    <nav>
        <a href="/ron-entregas/dashboard.php">Dashboard</a>
        <a class="active" href="/ron-entregas/perfil.php">Perfil</a>
        <a href="/ron-entregas/alterar_senha.php">Alterar Senha</a>
        <a href="/ron-entregas/php/logout.php" class="logout">Sair</a>
    </nav>
</aside>

<!-- CONTEÚDO -->
<main class="main">

<header class="topbar">
    👤 Meu Perfil
</header>

<div class="content">

    <div class="card-form">

        <h3>Dados do perfil</h3>
        <p class="sub">Atualize suas informações pessoais</p>

        <!-- MENSAGENS -->
        <?php if (isset($_SESSION['msg_erro'])): ?>
            <div class="alert erro"><?= $_SESSION['msg_erro']; ?></div>
            <?php unset($_SESSION['msg_erro']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['msg_sucesso'])): ?>
            <div class="alert sucesso"><?= $_SESSION['msg_sucesso']; ?></div>
            <?php unset($_SESSION['msg_sucesso']); ?>
        <?php endif; ?>

        <form method="POST" action="php/atualizar_perfil.php">

            <div class="input-group">
                <label>Nome</label>
                <input type="text" name="nome" value="<?= htmlspecialchars($nome) ?>" required>
            </div>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>

            <div class="input-group">
                <label>Telefone</label>
                <input type="text" name="telefone" value="<?= htmlspecialchars($telefone) ?>">
            </div>

            <button type="submit" class="btn">Salvar alterações</button>

        </form>

    </div>

</div>

</main>
</div>

</body>
</html>
