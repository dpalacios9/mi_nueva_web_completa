<?php
// ==========================================
// CONFIGURACIÓN DE CONEXIÓN
// ==========================================

// --- [ OPCIÓN A: TU MAC (LOCAL) ] ---
$host = "localhost";
$user = "root"; 
$pass = ""; 
$db   = "proyecto_web_seguro";

/* // --- [ OPCIÓN B: INTERNET (HOSTING) ] ---
// (Activa esto solo cuando subas a internet borrando los /* de arriba)
$host = "localhost"; 
$user = "usuario_hosting"; 
$pass = "clave_segura"; 
$db   = "nombre_bd_hosting";
*/

// ==========================================
// EJECUCIÓN DE LA CONEXIÓN
// ==========================================
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4"); 
?>