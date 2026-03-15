<?php
require_once '../config/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $remitente_id    = $_SESSION['usuario_id'];
    $usuario_destino = $_POST['usuario_destino'];
    $nombre_visible  = mysqli_real_escape_string($conn, $_POST['nombre_archivo']);
    $prioridad       = $_POST['prioridad'];
    $vencimiento     = $_POST['fecha_vencimiento'];
    $observaciones   = mysqli_real_escape_string($conn, $_POST['observaciones']);

    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === 0) {
        $ext = pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION);
        $nuevo_nombre = "vidda_share_" . time() . "." . $ext;
        
        if (move_uploaded_file($_FILES['archivo']['tmp_name'], "../public/uploads/documentos/" . $nuevo_nombre)) {
            $stmt = $conn->prepare("INSERT INTO archivos (usuario_id, remitente_id, nombre_visible, ruta_archivo, prioridad, fecha_vencimiento, observaciones) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisssss", $usuario_destino, $remitente_id, $nombre_visible, $nuevo_nombre, $prioridad, $vencimiento, $observaciones);
            $stmt->execute();
            header("Location: ../public/index.php?envio=exito");
        }
    }
}