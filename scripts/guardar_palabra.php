<?php
require_once '../config/db.php';
session_start();

if ($_POST['nueva_palabra']) {
    $palabra = strtolower(trim($conn->real_escape_string($_POST['nueva_palabra'])));
    $usuario_id = $_SESSION['usuario_id'];
    
    $conn->query("INSERT INTO palabras_clave (usuario_id, palabra) VALUES ($usuario_id, '$palabra')");
}
header("Location: ../public/index.php");