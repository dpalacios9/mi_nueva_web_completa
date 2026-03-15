<?php
require_once '../config/db.php';
session_start();

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $fid = $_SESSION['familia_id'];
    
    // Cambiamos el estado de 'papelera' a 'activo'
    $sql = "UPDATE boveda SET estado = 'activo' WHERE id = $id AND familia_id = $fid";
    
    if($conn->query($sql)) {
        header("Location: ../public/boveda_completa.php?restaurado=ok");
    }
}
?>