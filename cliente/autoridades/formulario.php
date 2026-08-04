<?php
// formulario.php
require_once 'Autoridad.php';

$autoridadModel = new Autoridad();
$instituciones = $autoridadModel->obtenerInstituciones();

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$autoridad = $id ? $autoridadModel->obtenerPorId($id) : null;
$error = null;

$nombreArchivo = "";

// Lógica de procesamiento POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $institucion_id = $_POST['institucion_id'] ?? null;
    $nombre         = trim($_POST['nombre'] ?? '');
    $cargo          = trim($_POST['cargo'] ?? '');
    $estado         = isset($_POST['estado']) ? 1 : 0;
    
    // Mantener la firma actual si estamos editando
    $imagen_firma_url = $autoridad ? $autoridad['imagen_firma_url'] : '';

    // Subida de imagen de la firma
    if (isset($_FILES['imagen_firma']) && $_FILES['imagen_firma']['error'] === UPLOAD_ERR_OK) {
        $directorioDestino = '../gestor/assets/images/';

        if (!file_exists($directorioDestino)) {
            mkdir($directorioDestino, 0777, true);
        }

        $extension = strtolower(pathinfo($_FILES['imagen_firma']['name'], PATHINFO_EXTENSION));
        $extensionesPermitidas = ['png', 'jpg', 'jpeg', 'webp'];

        if (in_array($extension, $extensionesPermitidas)) {
            $nombreArchivo = time() . '_' . uniqid() . '.' . $extension;
            $rutaArchivo = $directorioDestino . $nombreArchivo;

            if (move_uploaded_file($_FILES['imagen_firma']['tmp_name'], $rutaArchivo)) {
                // Borrar la imagen antigua si se sube una nueva al editar
                if ($autoridad && !empty($autoridad['imagen_firma_url']) && file_exists($autoridad['imagen_firma_url'])) {
                    unlink($autoridad['imagen_firma_url']);
                }
                $imagen_firma_url = $rutaArchivo;
            } else {
                $error = "Error al mover el archivo de firma al servidor.";
            }
        } else {
            $error = "Formato de imagen no válido. Solo se permiten PNG, JPG o WEBP.";
        }
    }

    if (!$error) {
        if (empty($institucion_id) || empty($nombre) || empty($cargo)) {
            $error = "Por favor complete todos los campos requeridos.";
        } else {
            if ($id) {
                // Actualizar registro
                $res = $autoridadModel->actualizar($id, $institucion_id, $nombre, $cargo, $nombreArchivo, $estado);
                $msg = "actualizado";
            } else {
                // Crear nuevo registro
                $res = $autoridadModel->guardar($institucion_id, $nombre, $cargo, $nombreArchivo, $estado);
                $msg = "creado";
            }

            if ($res) {
                header("Location: index.php?msg=" . $msg);
                exit;
            } else {
                $error = "Ocurrió un error al guardar en la base de datos.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id ? 'Editar' : 'Nueva' ?> Autoridad - Sistema de Certificación</title>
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
                <a href="index.php" class="text-slate-300 hover:text-white transition">&larr; Volver al Listado</a>
            </nav>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="max-w-2xl mx-auto px-6 py-10 flex-1 w-full space-y-6">

        <?php if ($error): ?>
            <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-xl shadow-sm text-sm font-medium">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="bg-slate-900 px-6 py-4 text-white flex justify-between items-center">
                <div>
                    <h2 class="font-bold text-lg tracking-tight"><?= $id ? 'Editar Autoridad Académica' : 'Nueva Autoridad Académica' ?></h2>
                    <p class="text-xs text-slate-400">Complete los datos de la autoridad firmante</p>
                </div>
            </div>

            <form action="formulario.php<?= $id ? '?id=' . $id : '' ?>" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                
                <?php if ($id): ?>
                    <input type="hidden" name="id" value="<?= $id ?>">
                <?php endif; ?>

                <!-- Selección de Institución -->
                <div>
                    <label for="institucion_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                        Institución Académica <span class="text-rose-500">*</span>
                    </label>
                    <select id="institucion_id" name="institucion_id" required class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white">
                        <option value="">-- Seleccione una institución --</option>
                        <?php foreach ($instituciones as $inst): ?>
                            <option value="<?= $inst['id'] ?>" <?= ($autoridad && $autoridad['institucion_id'] == $inst['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($inst['nombre']) ?> <?= !empty($inst['nit']) ? ' (NIT: ' . htmlspecialchars($inst['nit']) . ')' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Nombre Completo -->
                <div>
                    <label for="nombre" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                        Nombre Completo <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nombre" name="nombre" required value="<?= $autoridad ? htmlspecialchars($autoridad['nombre']) : '' ?>" placeholder="Ej: Dr. Roberto Gómez" class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>

                <!-- Cargo -->
                <div>
                    <label for="cargo" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                        Cargo / Posición <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="cargo" name="cargo" required value="<?= $autoridad ? htmlspecialchars($autoridad['cargo']) : '' ?>" placeholder="Ej: Rector / Director Académico" class="w-full border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>

                <!-- Carga de Imagen de Firma -->
                <div>
                    <label for="imagen_firma" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                        Firma Digital (PNG / JPG)
                    </label>
                    <input type="file" id="imagen_firma" name="imagen_firma" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition border border-slate-300 rounded-lg p-1">
                    
                    <?php if ($autoridad && !empty("../gestor/assets/images/".$autoridad['imagen_firma_url']) && file_exists("../gestor/assets/images/".$autoridad['imagen_firma_url'])): ?>
                        <div class="mt-3 flex items-center space-x-3 bg-slate-50 p-2.5 rounded-lg border border-slate-200 w-fit">
                            <span class="text-xs text-slate-500">Firma actual:</span>
                            <img src="../gestor/assets/images/<?= $autoridad['imagen_firma_url'] ?>" alt="Firma" class="h-9 object-contain">
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Estado Activo/Inactivo -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Estado</label>
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="estado" value="1" <?= (!$autoridad || $autoridad['estado']) ? 'checked' : '' ?> class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-900 relative"></div>
                        <span class="ml-3 text-sm font-medium text-slate-700">Autoridad Activa</span>
                    </label>
                </div>

                <!-- Acciones -->
                <div class="pt-4 flex justify-end space-x-3 border-t border-slate-100">
                    <a href="index.php" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-lg transition">Cancelar</a>
                    <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white font-medium px-5 py-2 rounded-lg text-xs shadow transition">
                        <?= $id ? 'Actualizar Autoridad' : 'Guardar Autoridad' ?>
                    </button>
                </div>
            </form>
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
