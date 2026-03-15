<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../public/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $uid = $_SESSION['usuario_id'];
    $titulo = mysqli_real_escape_string($conn, $_POST['titulo']);
    $contenido = mysqli_real_escape_string($conn, $_POST['contenido']);

    $stmt = $conn->prepare("INSERT INTO notas_personales (usuario_id, titulo, contenido) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $uid, $titulo, $contenido);
    
    if ($stmt->execute()) {
        echo "<script>window.location.href='../public/index.php';</script>";
    } else {
        echo "<script>alert('Error al guardar la nota.'); window.history.back();</script>";
    }
}