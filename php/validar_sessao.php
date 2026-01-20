<?php
if (!isset($_SESSION['id'])) {
    header("Location: /ron-entregas/login.html");
    exit;
}

include __DIR__ . "/conexao.php";

$usuario_id = $_SESSION['id'];
$session_id = session_id();

/* Verifica se essa sessão ainda é válida */
$sql = "
    SELECT id 
    FROM sessoes 
    WHERE usuario_id = ? 
      AND session_id = ?
      AND ativa = 1
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "is", $usuario_id, $session_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    // Sessão inválida → derruba
    session_unset();
    session_destroy();
    header("Location: /ron-entregas/login.html?sessao=encerrada");
    exit;
}
