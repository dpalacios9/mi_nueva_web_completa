<?php
require_once '../config/db.php';
session_start();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $uid = $_SESSION['usuario_id'];

    // En lugar de borrar, lo marcamos como 'en_papelera = 1'
    $sql = "UPDATE archivos_personales SET en_papelera = 1 WHERE id = $id AND usuario_id = $uid";
    
    if ($conn->query($sql)) {
        header("Location: ../public/index.php?status=reciclado");
    }
}
?>