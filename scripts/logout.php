<?php
// /scripts/logout.php
session_start();

// Destruir todas las variables de sesión
$_SESSION = array();

// Destruir la sesión física
session_destroy();

// Redirigir al registro/login
header("Location: ../public/registro.php");
exit();