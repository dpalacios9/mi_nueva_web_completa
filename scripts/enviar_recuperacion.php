<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../includes/PHPMailer/src/Exception.php';
require '../includes/PHPMailer/src/PHPMailer.php';
require '../includes/PHPMailer/src/SMTP.php';
require_once '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    $res = $conn->query("SELECT id, nombre FROM usuarios WHERE email = '$email'");
    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        $token = bin2hex(random_bytes(20));
        $expira = date("Y-m-d H:i:s", strtotime('+1 hour'));

        $conn->query("INSERT INTO recuperacion_claves (usuario_id, token, expira) VALUES (".$user['id'].", '$token', '$expira')");

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'vidda.ecosistema@gmail.com';
            $mail->Password   = 'yqgdulvbyvedpxrn'; // Tu código de 16 letras sin espacios
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = 465;

            $mail->setFrom('vidda.ecosistema@gmail.com', 'Vidda Ecosistema');
            $mail->addAddress($email);

            $url = "http://localhost/mi_nueva_web/public/restablecer.php?token=$token";

            $mail->isHTML(true);
            $mail->Subject = 'Recuperar acceso a Vidda';
            $mail->Body    = "Hola " . $user['nombre'] . ",<br><br>Haz clic en el siguiente enlace para cambiar tu clave (vence en 1 hora):<br><a href='$url'>$url</a>";

            $mail->send();
            echo "<script>alert('Enlace enviado a tu correo'); window.location.href='../public/login.php';</script>";
        } catch (Exception $e) {
            echo "Error al enviar: {$mail->ErrorInfo}";
        }
    } else {
        echo "<script>alert('Correo no registrado'); window.history.back();</script>";
    }
}