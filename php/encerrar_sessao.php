<?php
session_start();

session_unset();
session_destroy();

session_start();
$_SESSION['msg_sucesso'] = "Sessão encerrada com sucesso.";

header("Location: /ron-entregas/dashboard.php");
exit;
