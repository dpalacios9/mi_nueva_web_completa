<?php
require_once '../../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id']) && isset($_SESSION['usuario_id'])) {
    $id = intval($_POST['id']);
    $u_id = $_SESSION['usuario_id'];

    $sql = "DELETE FROM notas WHERE id = '$id' AND usuario_id = '$u_id'";
    
    if ($conn->query($sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
}