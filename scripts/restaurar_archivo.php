<?php
require_once '../config/db.php';
session_start();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $uid = $_SESSION['usuario_id'];

    // Simplemente volvemos a poner el marcador en 0
    $sql = "UPDATE archivos_personales SET en_papelera = 0 WHERE id = $id AND usuario_id = $uid";
    
    if ($conn->query($sql)) {
        header("Location: ../public/papelera.php?status=restaurado");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>