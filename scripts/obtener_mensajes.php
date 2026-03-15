<?php
require_once '../config/db.php';
session_start();

if(!isset($_SESSION['familia_id'])) { exit; }

$usuario_id = $_SESSION['usuario_id'];
$familia_id = $_SESSION['familia_id'];

// Consulta simplificada para evitar errores de orden
$chat_query = "SELECT * FROM (
                SELECT m.*, u.nombre as autor, u.foto_perfil 
                FROM mensajes_chat m
                JOIN usuarios u ON m.usuario_id = u.id
                WHERE m.familia_id = $familia_id 
                ORDER BY m.id DESC 
                LIMIT 3
               ) sub ORDER BY id ASC";

$chat_res = $conn->query($chat_query);

if ($chat_res && $chat_res->num_rows > 0):
    while($m = $chat_res->fetch_assoc()):
        $es_mio = ($m['usuario_id'] == $usuario_id);
?>
    <div class="flex <?php echo $es_mio ? 'justify-end' : 'justify-start'; ?> items-end gap-2 animar-mensaje" 
         data-id="<?php echo $m['id']; ?>" 
         data-usuario="<?php echo $m['usuario_id']; ?>">
        
        <div class="max-w-[85%] <?php echo $es_mio ? 'items-end' : 'items-start'; ?> flex flex-col">
            <div class="p-3 shadow-sm <?php echo $es_mio ? 'bg-blue-600 text-white rounded-[1.5rem] rounded-br-none' : 'bg-slate-100 text-slate-800 rounded-[1.5rem] rounded-bl-none'; ?>">
                <?php if(!empty($m['archivo_adjunto'])): ?>
                    <img src="uploads/chat/<?php echo $m['archivo_adjunto']; ?>" class="max-w-full h-auto rounded-xl mb-1">
                <?php endif; ?>
                <p class="text-[10px] font-bold"><?php echo htmlspecialchars($m['mensaje']); ?></p>
            </div>
            <p class="text-[6px] text-slate-400 font-black mt-1 uppercase px-2"><?php echo $es_mio ? 'Tú' : $m['autor']; ?></p>
        </div>
    </div>
<?php endwhile; 
else:
    echo '<p class="text-[8px] text-center text-slate-400 italic">No hay mensajes recientes.</p>';
endif; ?>