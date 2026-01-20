<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$host = "localhost";
$usuario = "root";
$senha = "4823"; // a mesma que você usa no app MySQL
$banco = "site_frete";
$porta = 3306;

$conn = mysqli_connect($host, $usuario, $senha, $banco, $porta);

if (!$conn) {
    die("Erro de conexão: " . mysqli_connect_error());
}
?>
