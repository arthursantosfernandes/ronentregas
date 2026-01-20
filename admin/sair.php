<?php
session_start();

unset($_SESSION["admin_logado"], $_SESSION["admin_id"], $_SESSION["admin_nome"]);
session_regenerate_id(true);

header("Location: ../index.php");
exit;
