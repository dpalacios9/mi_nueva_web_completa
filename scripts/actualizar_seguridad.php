<?php
require_once '../config/db.php';
session_start();
$uid = $_SESSION['usuario_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $celular = mysqli_real_escape_string($conn, $_POST['celular']);
    $n_pass = $_POST['n_pass'];
    $c_pass = $_POST['c_pass'];

    // Actualizar datos básicos
    $conn->query("UPDATE usuarios SET nombre = '$nombre', celular = '$celular' WHERE id = $uid");

    // Lógica para cambio de clave
    if (!empty($n_pass)) {
        if ($n_pass === $c_pass) {
            $nuevo_hash = password_hash($n_pass, PASSWORD_DEFAULT);
            $conn->query("UPDATE usuarios SET password_hash = '$nuevo_hash' WHERE id = $uid");
            echo "<script>alert('Datos y clave actualizados'); window.location.href='../public/index.php';</script>";
        } else {
            echo "<script>alert('Las contraseñas no coinciden'); window.history.back();</script>";
        }
    } else {
        header("Location: ../public/index.php");
    }
}