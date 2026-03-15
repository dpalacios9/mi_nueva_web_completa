<?php
require_once '../config/db.php';
session_start();

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $fid = $_SESSION['familia_id'];
    
    // Solo marcamos como papelera lo que es de la tabla boveda
    $sql = "UPDATE boveda SET estado = 'papelera' WHERE id = $id AND familia_id = $fid";
    
    if($conn->query($sql)) {
        header("Location: ../public/boveda_completa.php?movido=ok");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>