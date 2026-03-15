<?php
// /includes/auth.php
session_start();

/**
 * Verifica si existe una sesión activa
 */
function estaAutenticado() {
    return isset($_SESSION['usuario_id']);
}

/**
 * Bloquea el acceso si no hay sesión y redirige al registro
 */
function redireccionarSiNoAutenticado() {
    if (!estaAutenticado()) {
        header("Location: registro.php");
        exit();
    }
}
?>