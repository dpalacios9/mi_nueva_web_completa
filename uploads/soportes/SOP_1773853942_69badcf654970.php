<?php
require_once '../../config/db.php';
require_once '../../includes/auth.php';
redireccionarSiNoAutenticado();

$usuario_id = intval($_SESSION['usuario_id']);

// Configurar cabeceras para forzar la descarga como archivo Excel (CSV)
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Mis_Contactos_VIDDA.csv');

// Crear un puntero para escribir el archivo
$salida = fopen('php://output', 'w');

// Truco de magia: Escribir el "BOM" de UTF-8 para que Excel no dañe las tildes ni las ñ
fputs($salida, "\xEF\xBB\xBF");

// 1. Escribir los títulos de las columnas
fputcsv($salida, ['Nombre Completo', 'Empresa / Rol', 'Teléfono / WhatsApp', 'Correo Electrónico', 'Notas Adicionales']);

// 2. Traer los datos de la base de datos
$sql = "SELECT nombre, empresa, telefono, email, notas FROM contactos WHERE usuario_id = '$usuario_id' ORDER BY nombre ASC";
$res = $conn->query($sql);

// 3. Escribir cada contacto como una fila en el Excel
if ($res) {
    while ($fila = $res->fetch_assoc()) {
        fputcsv($salida, $fila);
    }
}

// Cerrar y enviar
fclose($salida);
exit();
?>