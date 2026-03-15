<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../public/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = intval($_SESSION['usuario_id']);
    $nota_id = intval($_POST['id']);
    
    // Limpiamos los textos para evitar inyecciones SQL
    $titulo = mysqli_real_escape_string($conn, $_POST['titulo']);
    $contenido = mysqli_real_escape_string($conn, $_POST['contenido']);

    // Actualizamos la nota solo si pertenece a este usuario
    $sql = "UPDATE notas_personales SET titulo = '$titulo', contenido = '$contenido' WHERE id = $nota_id AND usuario_id = $usuario_id";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>window.location.href='../public/index.php';</script>";
    } else {
        echo "<script>alert('Error al actualizar la nota: " . $conn->error . "'); window.history.back();</script>";
    }
}
?>