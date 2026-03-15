<?php
require_once '../config/db.php';
session_start();

// 1. Verificación de seguridad
if (!isset($_SESSION['usuario_id']) || $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../public/index.php");
    exit();
}

$usuario_id = intval($_SESSION['usuario_id']);
$codigo = trim(mysqli_real_escape_string($conn, $_POST['codigo_acceso']));

if (empty($codigo)) {
    header("Location: ../public/unirse_familia.php?error=codigo_invalido");
    exit();
}

// 2. Buscar si la familia existe por su código
$sql_familia = "SELECT id FROM familias WHERE codigo_acceso = '$codigo' LIMIT 1";
$res_familia = $conn->query($sql_familia);

if ($res_familia && $res_familia->num_rows > 0) {
    $familia = $res_familia->fetch_assoc();
    $familia_id = $familia['id'];

    // 3. Verificar si el usuario ya pertenece a esta familia para no duplicar
    $check_exist = $conn->query("SELECT id FROM familia_miembros WHERE usuario_id = $usuario_id AND familia_id = $familia_id");
    
    if ($check_exist->num_rows === 0) {
        // 4. Insertar la nueva relación
        $sql_insert = "INSERT INTO familia_miembros (usuario_id, familia_id, rol, fecha_union) 
                       VALUES ($usuario_id, $familia_id, 'miembro', NOW())";
        
        if ($conn->query($sql_insert)) {
            // Éxito: Lo mandamos al index y activamos la nueva familia en la sesión
            $_SESSION['familia_id'] = $familia_id;
            header("Location: ../public/index.php?status=familia_unida");
            exit();
        } else {
            // Error de base de datos
            header("Location: ../public/unirse_familia.php?error=db_error");
            exit();
        }
    } else {
        // El usuario ya estaba en la familia, solo lo mandamos al dashboard
        $_SESSION['familia_id'] = $familia_id;
        header("Location: ../public/index.php?status=ya_eras_miembro");
        exit();
    }
} else {
    // 5. Código no encontrado
    header("Location: ../public/unirse_familia.php?error=codigo_invalido");
    exit();
}