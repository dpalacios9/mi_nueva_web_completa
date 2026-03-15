<?php
// config/db.php
$host = "localhost";
$user = "root"; 
$pass = ""; // En XAMPP para Mac usualmente está vacío
$db   = "proyecto_web_seguro";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4"); // Para que acepte tildes y la 'ñ'
?>