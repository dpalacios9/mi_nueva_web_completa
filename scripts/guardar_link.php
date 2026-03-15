<?php
// Forzar a PHP a mostrar todos los errores ocultos
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../config/db.php';
session_start();

// 1. Verificar si la sesión existe
if (!isset($_SESSION['usuario_id'])) {
    die("❌ Error Crítico: No hay sesión de usuario iniciada.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $uid = intval($_SESSION['usuario_id']); 
    $titulo = mysqli_real_escape_string($conn, $_POST['titulo'] ?? '');
    $url = mysqli_real_escape_string($conn, $_POST['url'] ?? '');
    $categoria = mysqli_real_escape_string($conn, $_POST['categoria'] ?? 'Sin Categoría');

    // 2. Verificar la consulta
    $sql = "INSERT INTO enlaces_personales (usuario_id, titulo, url, categoria) VALUES ('$uid', '$titulo', '$url', '$categoria')";
    
    if ($conn->query($sql) === TRUE) {
        // Si guarda perfecto, te regresa al panel
        header("Location: ../public/index.php");
        exit();
    } else {
        // Si falla, en lugar de una ventanita pequeña, te muestra esta pantalla gigante con el error
        echo "<div style='background: #fee2e2; color: #991b1b; padding: 30px; font-family: Arial; border-radius: 15px; max-width: 600px; margin: 50px auto; border: 2px solid #ef4444; box-shadow: 0 10px 15px rgba(0,0,0,0.1);'>";
        echo "<h2 style='margin-top:0;'>🚨 Error al guardar en la Base de Datos</h2>";
        echo "<p><strong>El error exacto de MySQL es:</strong></p>";
        echo "<div style='background: #fff; padding: 15px; border-radius: 8px; color: #000; font-family: monospace; font-size: 16px;'>" . $conn->error . "</div>";
        echo "<br><p><strong>La instrucción que se intentó ejecutar fue:</strong></p>";
        echo "<div style='background: #fff; padding: 15px; border-radius: 8px; color: #000; font-family: monospace; font-size: 14px;'>" . $sql . "</div>";
        echo "<br><a href='../public/nuevo_link.php' style='display:inline-block; padding: 10px 20px; background: #991b1b; color: white; text-decoration: none; border-radius: 8px; font-weight: bold;'>← Volver a intentar</a>";
        echo "</div>";
        die();
    }
} else {
    die("❌ Error: Tienes que enviar el formulario con el botón, no puedes entrar directamente a este archivo.");
}
?>