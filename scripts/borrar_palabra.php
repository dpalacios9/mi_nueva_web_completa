<?php
require_once '../config/db.php';
session_start();

$id = intval($_GET['id']);
$usuario_id = $_SESSION['usuario_id'];

$conn->query("DELETE FROM palabras_clave WHERE id = $id AND usuario_id = $usuario_id");
header("Location: ../public/index.php");