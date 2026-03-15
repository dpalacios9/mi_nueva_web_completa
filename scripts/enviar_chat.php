<?php
require_once '../config/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['usuario_id'])) {
    $uid = $_SESSION['usuario_id'];
    $fid = $_POST['familia_id'];
    $msg = mysqli_real_escape_string($conn, $_POST['mensaje']);
    
    $archivo_nombre = null;
    $tipo_archivo = null;

    // Lógica para subir la foto
    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] == 0) {
        $ruta_destino = "../public/uploads/chat/";
        $extension = pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION);
        $archivo_nombre = time() . "_" . uniqid() . "." . $extension;
        
        if (move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta_destino . $archivo_nombre)) {
            $tipo_archivo = (in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif'])) ? 'imagen' : 'archivo';
        }
    }

    $sql = "INSERT INTO mensajes_chat (familia_id, usuario_id, mensaje, archivo_adjunto, tipo_archivo) 
            VALUES ($fid, $uid, '$msg', '$archivo_nombre', '$tipo_archivo')";
    
    if ($conn->query($sql)) {
        header("Location: ../public/index.php?status=enviado#chat");
    }
}