<?php
session_start();
include "php/conexao.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.html");
    exit;
}

$id = $_SESSION['id'];

$sql = "SELECT nome, email, telefone, cpf, tipo_caminhao 
        FROM caminhoneiros 
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$usuario = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Perfil</title>
</head>
<body>

<h2>Editar seus dados</h2>

<form action="php/atualizar_perfil.php" method="POST">

    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?php echo $usuario['nome']; ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo $usuario['email']; ?>" required><br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone" value="<?php echo $usuario['telefone']; ?>"><br><br>

    <label>CPF:</label><br>
    <input type="text" name="cpf" value="<?php echo $usuario['cpf']; ?>"><br><br>

    <label>Tipo de caminhão:</label><br>
    <input type="text" name="tipo_caminhao" value="<?php echo $usuario['tipo_caminhao']; ?>"><br><br>

    <button type="submit">Salvar alterações</button>

</form>

<br>
<a href="dashboard.php">Voltar</a>

</body>
</html>
