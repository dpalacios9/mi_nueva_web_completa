<?php
require_once '../../config/db.php';
session_start();

header('Content-Type: application/json');


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['usuario_id'])) {
    $u_id = $_SESSION['usuario_id'];
    $detalles = $conn->real_escape_string($_POST['detalles']);
    
    // Aquí es donde en el futuro conectaremos con la API de OpenAI/Gemini
    // Por ahora, simulamos que la IA guardó el evento en el cache local
    $sql = "INSERT INTO google_events_cache (usuario_id, titulo, fecha_inicio) 
            VALUES ('$u_id', 'Cita pendiente: $detalles', NOW() + INTERVAL 1 DAY)";

    if ($conn->query($sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Evento guardado']);
    } else {
        echo json_encode(['status' => 'error', 'message' => $conn->error]);
    }
}
?>
