<?php
require_once '../config/db.php';
session_start();

if (isset($_GET['id']) && isset($_SESSION['usuario_id'])) {
    $familia_id = intval($_GET['id']);
    $usuario_id = $_SESSION['usuario_id'];

    // Verificamos por seguridad que el usuario realmente pertenezca a esa familia
    $check = $conn->query("SELECT id FROM familia_miembros WHERE usuario_id = $usuario_id AND familia_id = $familia_id");
    
    if ($check && $check->num_rows > 0) {
        $_SESSION['familia_id'] = $familia_id;
        header("Location: ../public/index.php?familia_cambiada=1");
    } else {
        header("Location: ../public/index.php?error=acceso_denegado");
    }
}
exit();