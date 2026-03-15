<?php
require_once '../../config/db.php';
session_start();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id']) && isset($_SESSION['usuario_id'])) {
    $id = intval($_POST['id']);
    $u_id = $_SESSION['usuario_id'];

    // 1. Primero buscamos el nombre del archivo para borrarlo físicamente
    $sql_busca = "SELECT nombre_archivo FROM boveda WHERE id = '$id' AND usuario_id = '$u_id'";
    $res = $conn->query($sql_busca);
    
    if ($res->num_rows > 0) {
        $doc = $res->fetch_assoc();
        $ruta = "../uploads/boveda/" . $doc['nombre_archivo'];

        // 2. Borramos el registro de la BD
        $sql_del = "DELETE FROM boveda WHERE id = '$id' AND usuario_id = '$u_id'";
        
        if ($conn->query($sql_del)) {
            // 3. Si se borró de la BD, intentamos borrar el archivo real
            if (file_exists($ruta)) {
                unlink($ruta);
            }
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No se pudo borrar de la base de datos']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Archivo no encontrado']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Acceso no autorizado']);
}
?>