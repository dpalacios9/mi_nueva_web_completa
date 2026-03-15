<?php
require_once '../../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['usuario_id'])) {
    $u_id = intval($_SESSION['usuario_id']);
    $contenido = $conn->real_escape_string($_POST['contenido']);

    if (!empty($contenido)) {
        $sql = "INSERT INTO notas (usuario_id, contenido) VALUES ('$u_id', '$contenido')";
        if ($conn->query($sql)) {
            header("Location: ../index.php");
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        header("Location: ../index.php");
    }
} else {
    die("Acceso denegado.");
}