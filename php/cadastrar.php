<?php
require __DIR__ . "/conexao.php";

/* ===============================
   Aceita apenas POST
================================ */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../cadastro.html");
    exit;
}

/* ===============================
   Dados do formulário
================================ */
$nome      = trim($_POST["nome"] ?? "");
$email     = trim($_POST["email"] ?? "");
$telefone  = trim($_POST["telefone"] ?? "");
$cpf       = trim($_POST["cpf"] ?? "");
$tipo      = trim($_POST["tipo_caminhao"] ?? "");
$zona      = trim($_POST["zona"] ?? "");
$bairro    = trim($_POST["municipio"] ?? ""); // continua como "municipio" no banco, mas no site é Bairro
$especificacoes = trim($_POST["especificacoes_carga"] ?? "");
$senha     = $_POST["senha"] ?? "";

/* ===============================
   Validações básicas
================================ */
if (
    $nome === "" || $email === "" || $telefone === "" || $cpf === "" ||
    $tipo === "" || $zona === "" || $bairro === "" || $especificacoes === "" || $senha === ""
) {
    echo "<script>
        alert('Por favor, preencha todos os campos.');
        window.location.href = '../cadastro.html';
    </script>";
    exit;
}

/* Evita valores fora da lista de zonas */
$zonasValidas = ["Zona Sul", "Zona Leste", "Zona Oeste", "Zona Norte", "Centro"];
if (!in_array($zona, $zonasValidas, true)) {
    echo "<script>
        alert('Selecione uma região (zona) válida.');
        window.location.href = '../cadastro.html';
    </script>";
    exit;
}

/* ===============================
   Verificar se e-mail já existe
================================ */
$check = mysqli_prepare($conn, "SELECT id FROM caminhoneiros WHERE email = ?");
mysqli_stmt_bind_param($check, "s", $email);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);

if (mysqli_stmt_num_rows($check) > 0) {
    echo "<script>
        alert('Este e-mail já está cadastrado.');
        window.location.href = '../cadastro.html';
    </script>";
    exit;
}

/* ===============================
   Verificar se CPF já existe
================================ */
$checkCpf = mysqli_prepare($conn, "SELECT id FROM caminhoneiros WHERE cpf = ?");
mysqli_stmt_bind_param($checkCpf, "s", $cpf);
mysqli_stmt_execute($checkCpf);
mysqli_stmt_store_result($checkCpf);

if (mysqli_stmt_num_rows($checkCpf) > 0) {
    echo "<script>
        alert('Este CPF já está cadastrado.');
        window.location.href = '../cadastro.html';
    </script>";
    exit;
}

/* ===============================
   Criptografar senha
================================ */
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

/* ===============================
   Inserir no banco (com novos campos)
================================ */
$sql = "INSERT INTO caminhoneiros
(nome, email, telefone, cpf, tipo_caminhao, zona, municipio, especificacoes_carga, senha)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    echo "Erro ao preparar: " . mysqli_error($conn);
    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    "sssssssss",
    $nome,
    $email,
    $telefone,
    $cpf,
    $tipo,
    $zona,
    $bairro,
    $especificacoes,
    $senha_hash
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../login.html?cadastro=ok");
    exit;
} else {
    echo "Erro ao cadastrar: " . mysqli_error($conn);
    exit;
}
