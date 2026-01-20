<?php
session_start();

session_unset();
session_destroy();

header("Location: /ron-entregas/login.html");
exit;
