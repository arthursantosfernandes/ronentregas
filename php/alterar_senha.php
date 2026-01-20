<?php
require __DIR__ . "/php/proteger.php";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Alterar Senha</title>
<link rel="stylesheet" href="../css/alterar_senha.css">

<div class="container">
    <h1>Alterar Senha</h1>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'ok'): ?>
        <div class="alert sucesso">Senha alterada com sucesso!</div>
    <?php endif; ?>

    <?php if (isset($_GET['erro'])): ?>
        <div class="alert erro">Erro ao alterar a senha</div>
    <?php endif; ?>

    <form method="POST" action="atualizar_senha.php">
        <label>Senha atual</label>
        <input type="password" name="senha_atual" required>

        <label>Nova senha</label>
        <input type="password" name="nova_senha" required>

        <label>Confirmar nova senha</label>
        <input type="password" name="confirmar_senha" required>

        <button type="submit">Salvar</button>
    </form>

    <a class="voltar" href="../dashboard.php">← Voltar ao dashboard</a>
</div>


</body>
</html>
