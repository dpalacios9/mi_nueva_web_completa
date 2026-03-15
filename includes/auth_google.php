<?php
require_once '../../config/db.php';
session_start();

header('Content-Type: application/json');

// Recibir los datos del fetch de JS
$input = json_decode(file_get_contents('php://input'), true);

if (isset($input['token']) && isset($_SESSION['usuario_id'])) {
    $token = $conn->real_escape_string($input['token']);
    $u_id = intval($_SESSION['usuario_id']);

    // Guardamos el token en la nueva columna
    $sql = "UPDATE usuarios SET google_access_token = '$token' WHERE id = '$u_id'";
    
    if ($conn->query($sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Google vinculado correctamente']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al guardar: ' . $conn->error]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Faltan datos o sesión no iniciada']);
}
?>