<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../public/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $link_id = intval($_GET['id']);
    $usuario_id = $_SESSION['usuario_id'];

    // Eliminamos asegurando que el enlace pertenece a ti
    $stmt = $conn->prepare("DELETE FROM enlaces_personales WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $link_id, $usuario_id);
    $stmt->execute();
}

// Volver al index
header("Location: ../public/index.php");
exit();