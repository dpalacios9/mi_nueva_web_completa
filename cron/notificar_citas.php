<?php
require_once __DIR__ . '/../config/db.php';

// IMPORTANTE: Hora de Neiva
date_default_timezone_set('America/Bogota');

$ahora = new DateTime();
$fecha_hoy = $ahora->format('Y-m-d');

// Buscamos citas de HOY que ocurran en los próximos 30 minutos
$sql = "SELECT a.*, u.email, u.nombre 
        FROM agenda_eventos a 
        JOIN usuarios u ON a.usuario_id = u.id 
        WHERE a.fecha = '$fecha_hoy' 
        AND a.hora <= (SELECT DATE_FORMAT(DATE_ADD(NOW(), INTERVAL 30 MINUTE), '%H:%i:%s'))
        AND a.hora >= (SELECT DATE_FORMAT(NOW(), '%H:%i:%s'))
        AND a.notificado = 0";

$res = $conn->query($sql);

if ($res && $res->num_rows > 0) {
    while ($cita = $res->fetch_assoc()) {
        $to = $cita['email'];
        $subject = "🔔 RECORDATORIO: " . $cita['titulo'] . " - VIDDA";
        
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: VIDDA Engineering <no-reply@vidda.com.co>" . "\r\n";

        $mensaje_html = "
        <div style='font-family: sans-serif; max-width: 600px; border: 1px solid #eee; border-radius: 20px; overflow: hidden;'>
            <div style='background: #2563eb; padding: 20px; text-align: center;'>
                <h1 style='color: white; margin: 0; font-style: italic;'>VIDDA<span style='color: #93c5fd;'>.</span></h1>
            </div>
            <div style='padding: 30px; color: #334155;'>
                <h2 style='color: #1e293b;'>Hola, " . htmlspecialchars($cita['nombre']) . "</h2>
                <p>Tienes un compromiso programado en 30 minutos:</p>
                <div style='background: #f8fafc; padding: 20px; border-radius: 15px; margin: 20px 0;'>
                    <p style='margin: 5px 0;'><strong>Compromiso:</strong> " . htmlspecialchars($cita['titulo']) . "</p>
                    <p style='margin: 5px 0;'><strong>Lugar:</strong> " . htmlspecialchars($cita['lugar']) . "</p>
                    <p style='margin: 5px 0;'><strong>Hora:</strong> " . date('h:i A', strtotime($cita['hora'])) . "</p>
                </div>
            </div>
            <div style='background: #f1f5f9; padding: 15px; text-align: center; font-size: 10px; color: #64748b;'>
                © " . date('Y') . " VIDDA Engineering | Neiva.
            </div>
        </div>";

        if (mail($to, $subject, $mensaje_html, $headers)) {
            $id_cita = $cita['id'];
            $conn->query("UPDATE agenda_eventos SET notificado = 1 WHERE id = '$id_cita'");
            echo "✅ Notificación enviada para: " . $cita['titulo'] . "<br>";
        }
    }
} else {
    echo "🕰️ Sin citas pendientes de notificación inmediata.";
}