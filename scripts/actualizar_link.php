<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../public/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = intval($_SESSION['usuario_id']);
    $link_id = intval($_POST['id']);
    
    $titulo = mysqli_real_escape_string($conn, $_POST['titulo']);
    $url = mysqli_real_escape_string($conn, $_POST['url']);
    $categoria = mysqli_real_escape_string($conn, $_POST['categoria']);

    $sql = "UPDATE enlaces_personales SET titulo = '$titulo', url = '$url', categoria = '$categoria' WHERE id = $link_id AND usuario_id = $usuario_id";
    
    if ($conn->query($sql) === TRUE) {
        // Regresa a donde estábamos, puede ser mis_enlaces o index
        echo "<script>window.location.href='../public/mis_enlaces.php';</script>";
    } else {
        echo "<script>alert('Error al actualizar: " . $conn->error . "'); window.history.back();</script>";
    }
}
?>