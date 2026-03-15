<?php
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = mysqli_real_escape_string($conn, $_POST['token']);
    $nueva_pass = $_POST['nueva_pass'];

    // 1. Buscar a quién le pertenece ese token
    $res = $conn->query("SELECT usuario_id FROM recuperacion_claves WHERE token = '$token' LIMIT 1");
    
    if ($res->num_rows > 0) {
        $data = $res->fetch_assoc();
        $uid = $data['usuario_id'];
        
        // 2. Encriptar la nueva clave con el campo password_hash que tienes en tu DB
        $nuevo_hash = password_hash($nueva_pass, PASSWORD_DEFAULT);
        
        // 3. Actualizar la tabla usuarios
        $conn->query("UPDATE usuarios SET password_hash = '$nuevo_hash' WHERE id = $uid");
        
        // 4. Borrar el token para que no se use de nuevo
        $conn->query("DELETE FROM recuperacion_claves WHERE token = '$token'");

        echo "<script>alert('¡Identidad recuperada! Ya puedes iniciar sesión con tu nueva clave.'); window.location.href='../public/login.php';</script>";
    } else {
        echo "<script>alert('Error: Token inválido'); window.location.href='../public/login.php';</script>";
    }
}