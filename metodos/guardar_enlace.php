<?php
require_once '../../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['usuario_id'])) {
    $u_id = intval($_SESSION['usuario_id']);
    $titulo = $conn->real_escape_string($_POST['titulo']);
    $url = $conn->real_escape_string($_POST['url']);

    if (!empty($url)) {
        $sql = "INSERT INTO enlaces_rapidos (usuario_id, titulo, url) VALUES ('$u_id', '$titulo', '$url')";
        $conn->query($sql);
    }
    header("Location: ../index.php");
}