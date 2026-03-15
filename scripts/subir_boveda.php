<?php
require_once '../config/db.php';
session_start();

if ($_FILES['archivo']['name']) {
    $desc = $conn->real_escape_string($_POST['descripcion']); // Captura descripción
    $nombre_orig = $_FILES['archivo']['name'];
    $nuevo_nombre = time() . "_" . $nombre_orig; // Sigue siendo único por seguridad
    $ruta_destino = "../public/uploads/boveda/" . $nuevo_nombre;
    
    if (move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta_destino)) {
        $fid = $_SESSION['familia_id'];
        $uid = $_SESSION['usuario_id'];
        $ext = pathinfo($nombre_orig, PATHINFO_EXTENSION);
        
        // Guardamos el nuevo nombre físico pero con la DESCRIPCIÓN que tú quieras
        $sql = "INSERT INTO boveda (familia_id, usuario_id, nombre_archivo, descripcion, tipo_archivo, estado) 
                VALUES ($fid, $uid, '$nuevo_nombre', '$desc', '$ext', 'activo')";
        $conn->query($sql);
    }
}
header("Location: ../public/boveda_completa.php");