<?php
session_start();
require __DIR__ . "/../php/conexao.php";

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"] ?? "");
  $senha = trim($_POST["senha"] ?? "");

  if ($email === "" || $senha === "") {
    $msg = "Preencha e-mail e senha.";
  } else {
    $sql = "SELECT id, nome, email, senha FROM admins WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($admin = mysqli_fetch_assoc($res)) {
      if (password_verify($senha, $admin["senha"])) {
        session_regenerate_id(true);
        $_SESSION["admin_logado"] = true;
        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_nome"] = $admin["nome"];
        header("Location: index.php");
        exit;
      }
    }

    $msg = "E-mail ou senha inválidos.";
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Login Gestor - Ron Entregas</title>
  <link rel="stylesheet" href="../css/login.css">
  <style>
    .msg { margin-bottom: 12px; color: #c62828; font-size: 14px; }
    .voltar { display:block; margin-top:12px; text-decoration:none; color:#ff6600; font-weight:bold; }
  </style>
</head>
<body>
  <div class="login-wrapper">
    <div class="login-box">
      <h2>Área do Gestor</h2>
      <p>Somente administradores</p>

      <?php if ($msg): ?>
        <div class="msg"><?= htmlspecialchars($msg) ?></div>
      <?php endif; ?>

      <form method="POST">
        <input type="email" name="email" placeholder="E-mail do admin" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Entrar</button>
      </form>

      <a class="voltar" href="../index.php">← Voltar ao site</a>
    </div>
  </div>
</body>
</html>
