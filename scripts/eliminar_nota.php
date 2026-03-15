<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../public/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $nota_id = intval($_GET['id']);
    $usuario_id = $_SESSION['usuario_id'];

    // Eliminamos asegurando que la nota pertenece al usuario logueado
    $stmt = $conn->prepare("DELETE FROM notas_personales WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $nota_id, $usuario_id);
    $stmt->execute();
}

// Volver al index
header("Location: ../public/index.php");
exit();