<?php
// 1. Cargar dependencias de PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Corregido: Quitamos la / inicial y usamos __DIR__
require_once __DIR__ . '/../phpmailer/src/Exception.php';
require_once __DIR__ . '/../phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/../phpmailer/src/SMTP.php';
require_once __DIR__ . '/../config/db.php';

// El resto del código que tienes está perfecto...


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['status' => 'error', 'msg' => 'Sesión no iniciada']);
    exit;
}

$accion = $_POST['accion'] ?? '';

if ($accion == 'enviar') {
    $usuario_id = $_SESSION['usuario_id'];
    $codigo = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    
    // Guardar código en la BD
    $conn->query("DELETE FROM codigos_mfa WHERE usuario_id = $usuario_id");
    $stmt = $conn->prepare("INSERT INTO codigos_mfa (usuario_id, codigo) VALUES (?, ?)");
    $stmt->bind_param("is", $usuario_id, $codigo);
    
    if ($stmt->execute()) {
        // Obtener datos del usuario
        $resUser = $conn->query("SELECT email, nombre FROM usuarios WHERE id = $usuario_id");
        $userObj = $resUser->fetch_assoc();
        $email_destino = $userObj['email'];
        $nombre_user = $userObj['nombre'];

        // ENVIAR CON PHPMAILER (Tu configuración de Gmail)
        $mail = new PHPMailer(true);
        $enviado = false;

        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com'; 
            $mail->SMTPAuth   = true;
            $mail->Username   = 'vidda.ecosistema@gmail.com'; 
            $mail->Password   = 'crltwjffflylmyll'; // Tu contraseña de aplicación
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom('vidda.ecosistema@gmail.com', 'VIDDA Seguridad');
            $mail->addAddress($email_destino, $nombre_user);
            
            $mail->isHTML(true);
            $mail->Subject = "🔑 Código de Acceso Bodega: $codigo";
            $mail->Body    = "
                <div style='font-family: sans-serif; border: 1px solid #eee; padding: 20px; border-radius: 10px;'>
                    <h2 style='color: #2563eb;'>Verificación de Seguridad</h2>
                    <p>Hola <b>$nombre_user</b>,</p>
                    <p>Has solicitado ver una contraseña en tu bodega. Tu código de acceso es:</p>
                    <div style='background: #f8fafc; padding: 20px; text-align: center; font-size: 32px; font-weight: bold; letter-spacing: 5px; color: #1e293b; border-radius: 10px;'>
                        $codigo
                    </div>
                    <p style='font-size: 12px; color: #64748b; margin-top: 20px;'>Este código expirará en 5 minutos por tu seguridad.</p>
                </div>";

            $enviado = $mail->send();
        } catch (Exception $e) {
            $enviado = false;
        }

        echo json_encode([
            'status' => 'success', 
            'enviado' => $enviado,
            'debug_codigo' => $codigo 
        ]);
    }
    exit;
}

if ($accion == 'verificar') {
    $usuario_id = $_SESSION['usuario_id'];
    $codigo_usuario = $_POST['codigo'] ?? '';

    $stmt = $conn->prepare("SELECT id FROM codigos_mfa WHERE usuario_id = ? AND codigo = ? AND expira_en > NOW()");
    $stmt->bind_param("is", $usuario_id, $codigo_usuario);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Código incorrecto']);
    }
    exit;
}