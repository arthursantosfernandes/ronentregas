<?php
include "conexao.php";

// Verifica se veio via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receber dados do formulário
    $nome     = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $email    = $_POST['email'];
    $mensagem = $_POST['mensagem'];

    // Inserir no banco
    $sql = "INSERT INTO contatos (nome, telefone, email, mensagem)
            VALUES ('$nome', '$telefone', '$email', '$mensagem')";

    if (mysqli_query($conexao, $sql)) {
        // Redireciona para a página principal com sucesso
        header("Location: ../index.php?sucesso=1");
        exit();
    } else {
        echo "Erro ao salvar: " . mysqli_error($conexao);
    }

} else {
    echo "Acesso inválido.";
}
?>

