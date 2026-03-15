<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../public/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $archivo_id = intval($_GET['id']);
    $usuario_id = $_SESSION['usuario_id'];

    // 1. Buscar la ruta del archivo físico para borrarlo del servidor
    $stmt = $conn->prepare("SELECT ruta_archivo FROM archivos_personales WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $archivo_id, $usuario_id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $archivo = $resultado->fetch_assoc();
        $ruta_fisica = '../public/uploads/personales/' . $archivo['ruta_archivo'];

        // 2. Si el archivo existe en el servidor, lo eliminamos
        if (file_exists($ruta_fisica)) {
            unlink($ruta_fisica);
        }

        // 3. Borrar el registro de la base de datos
        $stmt_delete = $conn->prepare("DELETE FROM archivos_personales WHERE id = ? AND usuario_id = ?");
        $stmt_delete->bind_param("ii", $archivo_id, $usuario_id);
        $stmt_delete->execute();
    }
}

// Volver al index
header("Location: ../public/index.php");
exit();