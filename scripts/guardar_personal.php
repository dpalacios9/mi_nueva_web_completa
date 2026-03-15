<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../public/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['archivo_privado'])) {
    $uid = $_SESSION['usuario_id'];
    $nombre_archivo = mysqli_real_escape_string($conn, $_POST['nombre_archivo']);
    
    $file = $_FILES['archivo_privado'];
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Lista negra: bloqueamos scripts maliciosos. Lo demás pasa.
    $forbidden = array('php', 'exe', 'sh', 'bat', 'js');

    if (!in_array($fileExt, $forbidden)) {
        if ($file['error'] === 0) {
            
            // Límite: 500MB
            if ($file['size'] < 500000000) { 
                
                $fileNameNew = "priv_" . $uid . "_" . time() . "_" . uniqid() . "." . $fileExt;
                $targetDir = '../public/uploads/personales/';
                $fileDestination = $targetDir . $fileNameNew;

                // 🚨 MAGIA AQUÍ: Si la carpeta no existe, la crea con permisos de lectura y escritura
                if (!file_exists($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }

                // Intentamos mover el archivo
                if (move_uploaded_file($file['tmp_name'], $fileDestination)) {
                    
                    $stmt = $conn->prepare("INSERT INTO archivos_personales (usuario_id, nombre_archivo, ruta_archivo) VALUES (?, ?, ?)");
                    $stmt->bind_param("iss", $uid, $nombre_archivo, $fileNameNew);
                    
                    if ($stmt->execute()) {
                        echo "<script>window.location.href='../public/index.php';</script>";
                    } else {
                        echo "<script>alert('Error guardando en la base de datos.'); window.history.back();</script>";
                    }
                } else {
                    echo "<script>alert('Error de permisos en tu Mac. Ve a la carpeta uploads, haz clic derecho -> Obtener Información, y pon Compartir y Permisos en Leer y Escribir.'); window.history.back();</script>";
                }
            } else {
                echo "<script>alert('El archivo es demasiado pesado (Límite: 500MB).'); window.history.back();</script>";
            }
        } else {
            echo "<script>alert('Error del servidor (Código " . $file['error'] . "). Recuerda modificar tu php.ini en XAMPP si es un video pesado.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Por seguridad, no se permiten archivos ejecutables (.php, .exe).'); window.history.back();</script>";
    }
} else {
    header("Location: ../public/index.php");
}