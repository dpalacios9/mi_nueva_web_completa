<?php
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre  = mysqli_real_escape_string($conn, $_POST['nombre']);
    $cedula  = mysqli_real_escape_string($conn, $_POST['cedula']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $celular = mysqli_real_escape_string($conn, $_POST['celular']);
    $fecha_n = mysqli_real_escape_string($conn, $_POST['fecha_nacimiento']);
    $pass    = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $tipo    = $_POST['tipo_familia'];
    
    $familia_id = null;
    $rol = 'Integrante';

    if ($tipo == 'nueva') {
        $nombre_fam = !empty($_POST['nombre_arbol']) ? mysqli_real_escape_string($conn, $_POST['nombre_arbol']) : "Familia " . $nombre;
        $codigo = strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)); 
        
        $stmt_fam = $conn->prepare("INSERT INTO familias (nombre_familia, codigo_acceso) VALUES (?, ?)");
        $stmt_fam->bind_param("ss", $nombre_fam, $codigo);
        $stmt_fam->execute();
        $familia_id = $conn->insert_id;
        $rol = 'Líder';
    } else {
        $codigo_input = strtoupper(mysqli_real_escape_string($conn, $_POST['codigo_familia']));
        $res_f = $conn->query("SELECT id FROM familias WHERE codigo_acceso = '$codigo_input'");
        if ($res_f->num_rows > 0) {
            $familia_id = $res_f->fetch_assoc()['id'];
        } else {
            die("<script>alert('Código no válido'); window.history.back();</script>");
        }
    }

    $foto = 'default.png';
    if (!empty($_FILES['foto']['name'])) {
        $foto = time() . "_" . $_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "../public/uploads/perfiles/" . $foto);
    }

    // Coincide exactamente con tu tabla: id, familia_id, rol_familiar, rol_id, nombre, email, celular, fecha_nacimiento, cedula, foto_perfil, password_hash...
    $stmt = $conn->prepare("INSERT INTO usuarios (familia_id, rol_familiar, nombre, email, celular, fecha_nacimiento, cedula, foto_perfil, password_hash) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssssss", $familia_id, $rol, $nombre, $email, $celular, $fecha_n, $cedula, $foto, $pass);
    
    if ($stmt->execute()) {
        $msg = ($tipo == 'nueva') ? "¡Árbol Creado! Código: $codigo" : "Bienvenido al árbol.";
        echo "<script>alert('$msg'); window.location.href='../public/login.php';</script>";
    } else {
        echo "Error en base de datos: " . $stmt->error;
    }
}