<?php
require_once 'importar.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Importación Masiva - Sistema de Certificados</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-xl w-full bg-slate-800 rounded-2xl shadow-2xl border border-slate-700 overflow-hidden">
        
        <!-- Header del Formulario -->
        <div class="px-8 pt-8 pb-6 border-b border-slate-700">
            <h1 class="text-xl font-bold text-white flex items-center gap-2">
                <i data-lucide="file-up" class="w-6 h-6 text-blue-400"></i>
                Carga Masiva de Datos
            </h1>
            <p class="text-sm text-slate-400 mt-1">
                Sube una sola tabla plana en formato Excel (.xlsx) o CSV (.csv) para registrar Instituciones, Programas y Estudiantes.
            </p>
        </div>

        <div class="p-8 space-y-6">

            <!-- Mensaje de Respuesta / Alertas -->
            <?php if (isset($resultado) && !empty($resultado)): ?>
                <?php $esExito = stristr($resultado, 'exitosa') !== false; ?>
                <div class="flex items-start p-4 rounded-xl border <?= $esExito ? 'bg-emerald-950/50 border-emerald-500/40 text-emerald-300' : 'bg-rose-950/50 border-rose-500/40 text-rose-300' ?>">
                    <i data-lucide="<?= $esExito ? 'check-circle-2' : 'alert-triangle' ?>" class="w-5 h-5 mr-3 mt-0.5 shrink-0"></i>
                    <div class="text-sm font-medium">
                        <?= htmlspecialchars($resultado, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Descarga de Plantillas -->
            <div class="p-4 rounded-xl bg-slate-900/60 border border-slate-700/80 flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-200">Plantillas de Carga</p>
                    <p class="text-xs text-slate-400 mt-0.5">Estructura unificada compatible</p>
                </div>
                <div class="flex space-x-2">
                    <a href="plantilla.php?formato=xlsx" class="px-3 py-1.5 text-xs font-semibold text-emerald-300 bg-emerald-950/60 hover:bg-emerald-900/60 border border-emerald-500/40 rounded-lg transition-colors flex items-center gap-1.5">
                        <i data-lucide="file-spreadsheet" class="w-4 h-4"></i> Excel (.xlsx)
                    </a>
                    <a href="plantilla.php?formato=csv" class="px-3 py-1.5 text-xs font-semibold text-blue-300 bg-blue-950/60 hover:bg-blue-900/60 border border-blue-500/40 rounded-lg transition-colors flex items-center gap-1.5">
                        <i data-lucide="file-text" class="w-4 h-4"></i> CSV (.csv)
                    </a>
                </div>
            </div>

            <!-- Formulario de Carga -->
            <form action="index.php" method="POST" enctype="multipart/form-data" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        Selecciona o arrastra el archivo:
                    </label>
                    <div id="drop-zone" class="relative border-2 border-dashed border-slate-600 hover:border-blue-500 rounded-xl p-6 text-center bg-slate-900/40 transition-colors cursor-pointer flex flex-col items-center justify-center space-y-2">
                        <i data-lucide="upload-cloud" class="w-10 h-10 text-slate-400"></i>
                        <span id="file-name" class="text-sm text-slate-300 font-medium">
                            Haz clic para examinar o arrastra tu archivo aquí
                        </span>
                        <span class="text-xs text-slate-500">
                            Soporta formatos .xlsx, .xls y .csv
                        </span>
                        <input type="file" id="archivo" name="archivo" accept=".xlsx, .xls, .csv" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    </div>
                </div>

                <button type="submit" class="w-full py-3 px-4 font-semibold text-white bg-blue-600 hover:bg-blue-500 active:bg-blue-700 rounded-xl shadow-lg transition-all flex items-center justify-center gap-2">
                    <i data-lucide="database-backup" class="w-5 h-5"></i>
                    Procesar e Importar
                </button>
            </form>

        </div>
    </div>

    <script>
        // Inicializar iconos
        lucide.createIcons();

        // Actualizar visualmente la zona drag & drop al seleccionar un archivo
        const fileInput = document.getElementById('archivo');
        const fileNameDisplay = document.getElementById('file-name');
        const dropZone = document.getElementById('drop-zone');

        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                fileNameDisplay.textContent = `Archivo seleccionado: ${e.target.files[0].name}`;
                dropZone.classList.add('border-blue-500', 'bg-blue-950/20');
            }
        });
    </script>
</body>
</html>
