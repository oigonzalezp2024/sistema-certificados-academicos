<?php
// index.php
require_once 'Autoridad.php';
$autoridadModel = new Autoridad();

// Procesar eliminación si viene el parámetro "eliminar"
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    if ($autoridadModel->eliminar($id)) {
        header("Location: index.php?msg=eliminado");
        exit;
    }
}

$autoridades = $autoridadModel->obtenerTodos();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Autoridades - Sistema de Certificación Académica</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 min-h-screen text-slate-800 flex flex-col justify-between font-sans antialiased">

    <!-- Navegación Superior -->
    <header class="bg-slate-900 text-white shadow-lg sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 py-3.5 flex flex-wrap justify-between items-center gap-4">
            <a href="index.php" class="flex items-center space-x-3 group">
                <div class="bg-blue-600 text-white font-black px-3 py-1.5 rounded-lg text-lg tracking-wider shadow group-hover:bg-blue-500 transition">
                    CERT
                </div>
                <div>
                    <h1 class="font-bold text-base leading-tight tracking-tight">Sistema de Certificación Académica</h1>
                    <p class="text-xs text-slate-400">Plataforma de emisión y validación de títulos</p>
                </div>
            </a>

            <nav class="flex items-center space-x-6 text-sm font-medium">
                <a href="../gestor/index.php" class="text-slate-300 hover:text-white transition">Volver</a>
                <a href="index.php" class="text-blue-400 font-semibold border-b-2 border-blue-500 pb-0.5">Autoridades</a>
            </nav>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="max-w-6xl mx-auto px-6 py-8 flex-1 w-full space-y-6">

        <!-- Encabezado de Sección -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-xl shadow-sm border border-slate-200/80">
            <div>
                <span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-1 rounded-md uppercase tracking-wider border border-blue-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                    Configuración Institucional
                </span>
                <h2 class="text-2xl font-bold text-slate-900 mt-2 tracking-tight">Gestión de Autoridades y Firmas</h2>
                <p class="text-sm text-slate-500 mt-0.5">Administre a los directivos habilitados para firmar digitalmente los certificados emitidos.</p>
            </div>
            <div>
                <a href="formulario.php" class="inline-flex items-center bg-blue-900 hover:bg-blue-800 text-white font-medium px-4 py-2.5 rounded-lg text-sm transition shadow-sm hover:shadow gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Nueva Autoridad</span>
                </a>
            </div>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'eliminado'): ?>
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl shadow-sm flex items-center justify-between transition-all">
                <div class="flex items-center space-x-3">
                    <div class="bg-emerald-100 text-emerald-700 rounded-full p-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <p class="text-sm font-medium">La autoridad y su firma asociada han sido eliminadas correctamente.</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-sm font-bold px-2">&times;</button>
            </div>
        <?php endif; ?>

        <!-- Tabla de Resultados -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 text-slate-200 text-xs uppercase tracking-wider border-b border-slate-800">
                            <th class="py-3.5 px-6 font-semibold">ID</th>
                            <th class="py-3.5 px-6 font-semibold">Institución</th>
                            <th class="py-3.5 px-6 font-semibold">Nombre</th>
                            <th class="py-3.5 px-6 font-semibold">Cargo</th>
                            <th class="py-3.5 px-6 font-semibold">Firma Digital</th>
                            <th class="py-3.5 px-6 font-semibold">Estado</th>
                            <th class="py-3.5 px-6 font-semibold text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <?php if (count($autoridades) > 0): ?>
                            <?php foreach ($autoridades as $row): ?>
                                <tr class="hover:bg-slate-50/80 transition duration-150">
                                    <td class="py-4 px-6 font-mono text-xs text-slate-400 font-medium">#<?= $row['id'] ?></td>
                                    <td class="py-4 px-6 text-slate-700 font-medium">
                                        <?= !empty($row['institucion_nombre']) ? htmlspecialchars($row['institucion_nombre']) : '<span class="text-slate-400 font-mono text-xs">ID: ' . $row['institucion_id'] . '</span>' ?>
                                    </td>
                                    <td class="py-4 px-6 font-semibold text-slate-900"><?= htmlspecialchars($row['nombre']) ?></td>
                                    <td class="py-4 px-6 text-slate-600 font-medium"><?= htmlspecialchars($row['cargo']) ?></td>
                                    <td class="py-4 px-6">
                                        <?php if (!empty("../gestor/assets/images/".$row['imagen_firma_url']) && file_exists("../gestor/assets/images/".$row['imagen_firma_url'])): ?>
                                            <div class="bg-slate-50 border border-slate-200 rounded-md p-1 inline-block shadow-2xs">
                                                <img src="../gestor/assets/images/<?= $row['imagen_firma_url'] ?>" alt="Firma" class="h-9 object-contain">
                                            </div>
                                        <?php else: ?>
                                            <span class="text-xs text-slate-400 italic bg-slate-100 px-2 py-1 rounded">Sin firma</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 px-6">
                                        <?php if ($row['estado']): ?>
                                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-md border border-emerald-200/60">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Activo
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 bg-rose-50 text-rose-700 text-xs font-semibold px-2.5 py-1 rounded-md border border-rose-200/60">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Inactivo
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 px-6 text-right space-x-1.5">
                                        <a href="formulario.php?id=<?= $row['id'] ?>" class="inline-flex items-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium px-3 py-1.5 rounded-md transition border border-slate-200">
                                            Editar
                                        </a>
                                        <a href="index.php?eliminar=<?= $row['id'] ?>" class="inline-flex items-center bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-medium px-3 py-1.5 rounded-md transition border border-rose-200" onclick="return confirm('¿Seguro que deseas eliminar esta autoridad? Se eliminará la imagen de firma del servidor.')">
                                            Eliminar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="py-12 text-center text-slate-400">
                                    <div class="text-4xl mb-2">📋</div>
                                    <p class="font-medium text-slate-600">No hay autoridades registradas en el sistema.</p>
                                    <p class="text-xs text-slate-400 mt-1">Haga clic en "Nueva Autoridad" para agregar el primer registro.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200/80 py-5 text-center text-xs text-slate-500">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-2">
            <p>Sistema de Certificados Académicos &copy; 2026. Todos los derechos reservados.</p>
            <p class="text-slate-400 font-mono">Arquitectura PHP PDO &amp; MySQL</p>
        </div>
    </footer>

</body>

</html>
