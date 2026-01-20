<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Proteção de login */
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: /ron-entregas/login.html");
    exit;
}
