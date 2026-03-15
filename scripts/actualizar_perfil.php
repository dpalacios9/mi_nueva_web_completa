<?php
require_once '../config/db.php';
session_start();
$uid = $_SESSION['usuario_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $celular = mysqli_real_escape_string($conn, $_POST['celular']);
    $n_pass = $_POST['n_pass'];
    $c_pass = $_POST['c_pass'];

    // 1. Actualizar Nombre y Celular
    $conn->query("UPDATE usuarios SET nombre = '$nombre', celular = '$celular' WHERE id = $uid");

    // 2. Procesar la foto si el usuario subió una nueva
    if (!empty($_FILES['foto']['name'])) {
        $fileExt = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = array('jpg', 'jpeg', 'png');
        
        if (in_array($fileExt, $allowed)) {
            // Genera un nombre único para que no se borren fotos de otros
            $fileNameNew = "perfil_" . $uid . "_" . time() . "." . $fileExt;
            $fileDestination = '../public/uploads/perfiles/' . $fileNameNew;
            
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $fileDestination)) {
                $conn->query("UPDATE usuarios SET foto_perfil = '$fileNameNew' WHERE id = $uid");
            }
        }
    }

    // 3. Procesar el cambio de contraseña si los campos no están vacíos
    if (!empty($n_pass)) {
        if ($n_pass === $c_pass) {
            $nuevo_hash = password_hash($n_pass, PASSWORD_DEFAULT);
            $conn->query("UPDATE usuarios SET password_hash = '$nuevo_hash' WHERE id = $uid");
        } else {
            echo "<script>alert('Las contraseñas no coinciden. Se actualizaron los demás datos.'); window.location.href='../public/perfil.php';</script>";
            exit();
        }
    }

    // Redirigir al inicio con éxito
    echo "<script>alert('¡Identidad actualizada exitosamente!'); window.location.href='../public/index.php';</script>";
}