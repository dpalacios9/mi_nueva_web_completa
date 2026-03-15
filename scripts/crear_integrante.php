<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../public/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_actual_id = intval($_SESSION['usuario_id']);
    
    // 1. Obtener familia del usuario actual
    $res_f = $conn->query("SELECT familia_id FROM usuarios WHERE id = $usuario_actual_id");
    $row_f = $res_f->fetch_assoc();
    $familia_id = intval($row_f['familia_id']);

    // 2. Limpiar datos del formulario
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol_familiar = mysqli_real_escape_string($conn, $_POST['rol_familiar'] ?? 'Integrante');

    // --- CONTROL DE DUPLICADOS ---
    $check_email = $conn->query("SELECT id FROM usuarios WHERE email = '$email'");
    
    if ($check_email && $check_email->num_rows > 0) {
        // Si el correo ya existe, mandamos un aviso y regresamos atrás
        echo "<script>
                alert('¡Atención! El correo [$email] ya está registrado en el sistema. Usa uno diferente.');
                window.history.back();
              </script>";
        exit();
    }
    // -----------------------------

    // 3. Si el correo es nuevo, procedemos a insertar
    $sql_insert = "INSERT INTO usuarios (nombre, email, password, familia_id, rol_familiar, rol_sistema, foto_perfil) 
                   VALUES ('$nombre', '$email', '$password', $familia_id, '$rol_familiar', 'Usuario', 'default.png')";
                   
    if ($conn->query($sql_insert) === TRUE) {
        echo "<script>
                alert('Familiar agregado con éxito.');
                window.location.href='../public/perfil.php';
              </script>";
    } else {
        echo "Error crítico: " . $conn->error;
    }
}
?>