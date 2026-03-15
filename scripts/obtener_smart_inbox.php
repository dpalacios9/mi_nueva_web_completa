<?php
require_once '../config/db.php';
session_start();

// Validaciones iniciales
if(!isset($_SESSION['familia_id']) || !isset($_SESSION['usuario_id'])) { exit; }

$familia_id = $_SESSION['familia_id'];
$usuario_id = $_SESSION['usuario_id'];
$hoy = date('Y-m-d');

// 1. Obtener palabras configuradas por el usuario
$palabras_res = $conn->query("SELECT palabra FROM palabras_clave WHERE usuario_id = $usuario_id");
$filtros = [];
while($row = $palabras_res->fetch_assoc()){
    $p = $conn->real_escape_string($row['palabra']);
    $filtros[] = "mensaje LIKE '%$p%'";
}

// Si no tiene palabras, salimos sin imprimir NADA (importante para el anti-parpadeo)
if (empty($filtros)) { exit; }

$condiciones = implode(" OR ", $filtros);

// 2. Buscar el último mensaje relevante de HOY
$smart_q = "SELECT id, mensaje FROM mensajes_chat 
            WHERE familia_id = $familia_id 
            AND ($condiciones)
            AND fecha_envio >= '$hoy' 
            ORDER BY id DESC LIMIT 1";

$res = $conn->query($smart_q);
$s = $res ? $res->fetch_assoc() : null;

// 3. Lógica de visualización y "candado" de sesión
if($s && (!isset($_SESSION['inbox_leido']) || $_SESSION['inbox_leido'] != $s['id'])): 
?><div class="bg-blue-600 p-4 rounded-[2rem] shadow-lg animar-entrada mx-6 mb-4 flex justify-between items-center text-white" id="banner-contenido" data-id="<?php echo $s['id']; ?>">
    <div class="flex items-center gap-3">
        <div class="bg-white/20 p-2 rounded-xl text-[10px]">⚡</div>
        <div>
            <p class="text-[7px] font-black uppercase opacity-70 tracking-widest">Pendiente detectado:</p>
            <p class="text-[10px] font-bold italic">"<?php echo htmlspecialchars($s['mensaje']); ?>"</p>
        </div>
    </div>
    <button onclick="cerrarInbox(<?php echo $s['id']; ?>)" class="hover:bg-white/20 p-2 rounded-full transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
</div><?php 
else:
    // Si no hay mensaje o ya se leyó, no imprimimos NADA
    exit;
endif; ?>