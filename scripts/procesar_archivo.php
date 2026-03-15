<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../public/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['documento'])) {
    $remitente_id = $_SESSION['usuario_id'];
    $destinatario_id = mysqli_real_escape_string($conn, $_POST['destinatario_id']);
    $nombre_visible = mysqli_real_escape_string($conn, $_POST['nombre_visible']);
    $prioridad = mysqli_real_escape_string($conn, $_POST['prioridad']);
    
    $file = $_FILES['documento'];
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];
    
    // Validar tipo de archivo
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = array('jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx');

    if (in_array($fileExt, $allowed)) {
        if ($fileError === 0) {
            if ($fileSize < 5000000) { // Menor a 5MB
                // Nombre encriptado para que no haya conflictos en la carpeta
                $fileNameNew = "doc_" . time() . "_" . uniqid() . "." . $fileExt;
                $fileDestination = '../public/uploads/documentos/' . $fileNameNew;

                if (move_uploaded_file($fileTmpName, $fileDestination)) {
                    // Guardar en la base de datos
                    $stmt = $conn->prepare("INSERT INTO archivos (usuario_id, remitente_id, nombre_visible, ruta_archivo, prioridad) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("iisss", $destinatario_id, $remitente_id, $nombre_visible, $fileNameNew, $prioridad);
                    
                    if ($stmt->execute()) {
                        echo "<script>alert('¡Documento enviado con éxito al buzón!'); window.location.href='../public/index.php';</script>";
                    } else {
                        echo "<script>alert('Error en base de datos.'); window.history.back();</script>";
                    }
                } else {
                    echo "<script>alert('Error al guardar el archivo en el servidor.'); window.history.back();</script>";
                }
            } else {
                echo "<script>alert('El archivo es muy pesado (máximo 5MB).'); window.history.back();</script>";
            }
        } else {
            echo "<script>alert('Hubo un error al subir el archivo.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Formato no permitido. Solo imágenes o documentos.'); window.history.back();</script>";
    }
} else {
    header("Location: ../public/index.php");
}