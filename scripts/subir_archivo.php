<?php
require_once '../config/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_destino = $_POST['usuario_destino'];
    $nombre_visible = mysqli_real_escape_string($conn, $_POST['nombre_archivo']);
    
    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === 0) {
        $nombre_real = $_FILES['archivo']['name'];
        $ext = pathinfo($nombre_real, PATHINFO_EXTENSION);
        $nuevo_nombre = "doc_" . time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
        $ruta_destino = "../public/uploads/documentos/" . $nuevo_nombre;

        if (move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta_destino)) {
            $stmt = $conn->prepare("INSERT INTO archivos (usuario_id, nombre_visible, ruta_archivo, es_publico) VALUES (?, ?, ?, 0)");
            $stmt->bind_param("iss", $usuario_destino, $nombre_visible, $nuevo_nombre);
            
            if ($stmt->execute()) {
                echo "<script>alert('Archivo asignado correctamente'); window.location.href='../public/admin.php';</script>";
            }
        }
    }
}