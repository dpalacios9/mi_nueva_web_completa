<section class="bg-white p-8 rounded-[3rem] shadow-sm border border-slate-50 flex flex-col h-[480px] relative overflow-hidden">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h3 class="text-[9px] font-black text-slate-300 uppercase tracking-[0.2em] italic">Pensamiento Rápido</h3>
            <p class="text-[14px] font-black text-slate-800 tracking-tighter">Notas y Enlaces</p>
        </div>
        <div class="p-2 bg-amber-50 text-amber-600 rounded-xl">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        </div>
    </div>

    <div class="mb-6">
        <form action="includes/guardar_nota.php" method="POST" class="relative">
            <input type="text" name="contenido" placeholder="Pega un link o escribe algo..." 
                   class="w-full bg-slate-50 border-none rounded-2xl py-4 px-5 text-[11px] font-medium focus:ring-2 focus:ring-amber-200 transition-all placeholder:text-slate-400" required>
            <button type="submit" class="absolute right-2 top-2 p-2 bg-white rounded-xl shadow-sm hover:bg-amber-500 hover:text-white transition-all text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M12 4v16m8-8H4"/></svg>
            </button>
        </form>
    </div>

    <div class="flex-1 space-y-3 overflow-y-auto pr-2" style="scrollbar-width: none;">
        <?php
        $sql_notas = "SELECT * FROM notas WHERE usuario_id = '$usuario_id' ORDER BY fecha_creacion DESC LIMIT 6";
        $res_n = $conn->query($sql_notas);

        if($res_n && $res_n->num_rows > 0):
            while($nota = $res_n->fetch_assoc()):
                $texto_crudo = $nota['contenido'];
                
                // 1. Limpiamos el texto de posibles etiquetas HTML maliciosas primero
                $texto_limpio = htmlspecialchars($texto_crudo, ENT_QUOTES, 'UTF-8');
                
                // 2. EXPRESIÓN REGULAR DEFINITIVA
                // Esta busca cualquier cosa que empiece con http, https o www
                $pattern = '/((http|https)\:\/\/[a-zA-Z0-9\-\.]+\.[a-zA-Z]{2,3}(\/\S*)?|[a-zA-Z0-9\-\.]+\.[a-zA-Z]{2,3}(\/\S*)?)/';
                
                // 3. Reemplazo con formato de link azul
                $texto_final = preg_replace_callback($pattern, function($matches) {
                    $url = $matches[0];
                    // Si no tiene http, se lo ponemos para que el link funcione
                    $href = (strpos($url, 'http') === 0) ? $url : 'http://' . $url;
                    return '<a href="'.$href.'" target="_blank" class="text-blue-600 font-bold underline break-all hover:text-blue-800 transition-all">'.$url.'</a>';
                }, $texto_limpio);
        ?>
            <div class="group p-4 bg-amber-50/30 rounded-[2rem] border border-amber-50 hover:bg-white hover:shadow-xl hover:shadow-amber-500/5 transition-all relative">
                <p class="text-[11px] text-slate-700 font-medium leading-relaxed mb-2">
                    <?php echo $texto_final; ?>
                </p>
                
                <div class="flex justify-between items-center mt-2">
                    <span class="text-[7px] font-black text-amber-600/30 uppercase italic"><?php echo date('d M, g:i a', strtotime($nota['fecha_creacion'])); ?></span>
                    
                    <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button onclick="editarNotaRapida(<?php echo $nota['id']; ?>, '<?php echo addslashes($nota['contenido']); ?>')" class="text-amber-500 hover:text-amber-700 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </button>
                        <button onclick="borrarNota(<?php echo $nota['id']; ?>)" class="text-red-300 hover:text-red-600 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        <?php endwhile; endif; ?>
    </div>

    <div class="mt-4 pt-4 border-t border-slate-50 text-center">
        <a href="notas_completas.php" class="text-[8px] font-black text-slate-300 hover:text-blue-600 uppercase tracking-widest transition-all">
            ADMINISTRAR TODAS LAS NOTAS
        </a>
    </div>
</section>