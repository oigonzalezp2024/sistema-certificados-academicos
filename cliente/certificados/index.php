<?php
// Requerimos el microservicio directamente para renderizado en servidor
require_once __DIR__ . '/config.php';

$certificados = [];
$errorMsg = null;

try {
    $pdo = getDBConnection();
    $sql = "SELECT 
                c.id AS certificado_id,
                c.codigo_verificacion,
                c.titulo_documento,
                e.nombre_completo AS estudiante,
                CONCAT(e.tipo_documento, ' ', e.numero_documento) AS documento_estudiante,
                i.nombre AS institucion,
                p.nombre AS programa,
                p.intensidad_horaria,
                pr.nombre_promocion,
                pr.fecha_inicio,
                pr.fecha_fin,
                c.ciudad_expedicion,
                c.fecha_expedicion,
                GROUP_CONCAT(
                    CONCAT(a.nombre, ' (', a.cargo, ')') 
                    ORDER BY pf.orden_firma ASC 
                    SEPARATOR ' / '
                ) AS firmantes
            FROM certificados c
            INNER JOIN estudiantes e ON c.estudiante_id = e.id
            INNER JOIN promociones pr ON c.promocion_id = pr.id
            INNER JOIN programas p ON pr.programa_id = p.id
            INNER JOIN instituciones i ON p.institucion_id = i.id
            INNER JOIN promocion_firmantes pf ON pr.id = pf.promocion_id
            INNER JOIN autoridades a ON pf.autoridad_id = a.id
            GROUP BY c.id
            LIMIT 15";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $certificados = $stmt->fetchAll();

} catch (PDOException $e) {
    $errorMsg = "Error al consultar los registros de la base de datos.";
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Últimos Certificados - Sistema de Gestión</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen text-slate-800 flex flex-col justify-between">

    <!-- Navegación Superior -->
    <header class="bg-blue-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap justify-between items-center gap-4">
            <a href="index.php" class="flex items-center space-x-3 group">
                <div class="bg-white text-blue-900 font-black px-3 py-1.5 rounded-lg text-lg tracking-wider shadow group-hover:bg-blue-100 transition">
                    CERT
                </div>
                <div>
                    <h1 class="font-bold text-lg leading-tight">Sistema de Certificación Académica</h1>
                    <p class="text-xs text-blue-200">Plataforma de emisión y validación de títulos</p>
                </div>
            </a>

            <nav class="flex items-center space-x-5 text-sm font-medium">
                <!-- Enlace explícito de retorno al Home -->
                <a href="../gestor/index.php" class="bg-blue-800 hover:bg-blue-700 text-white px-3 py-1.5 rounded-lg transition flex items-center gap-1.5 shadow-sm border border-blue-700">
                    <span>⬅️</span>
                    <span>Volver al Inicio</span>
                </a>
                <a href="../gestor/programas.php" class="hover:text-blue-200 transition">Gestionar Programas</a>
                <a href="../gestor/crear.php" class="hover:text-blue-200 transition">Emitir Nuevo</a>
                <a href="../gestor/buscar.php" class="hover:text-blue-200 transition">Buscar por Cédula</a>
            </nav>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="max-w-7xl mx-auto px-6 py-10 flex-1 w-full space-y-6">

        <!-- Banner Encabezado con Botón de Regreso -->
        <div class="bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 rounded-2xl p-6 text-white shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-2">
                <div class="flex items-center gap-2">
                    <span class="bg-blue-800 text-blue-200 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">
                        Registros Recientes
                    </span>
                </div>
                <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                    Primeros 15 Certificados Emitidos
                </h2>
                <p class="text-slate-300 text-sm">
                    Muestra detallada de títulos registrados con sus respectivas promociones, instituciones y firmantes autorizados.
                </p>
            </div>

            <div class="flex items-center gap-4 shrink-0">
                <!-- Botón de retorno al Home en el Banner -->
                <a href="../gestor/index.php" class="bg-white/10 hover:bg-white/20 text-white text-xs font-semibold px-4 py-2.5 rounded-xl border border-white/20 transition flex items-center gap-2 backdrop-blur-md">
                    <span>&larr;</span>
                    <span>Volver al Panel Principal</span>
                </a>

                <div class="bg-white/10 backdrop-blur-md rounded-xl p-3 px-5 text-center border border-white/10">
                    <span class="block text-2xl font-black text-white"><?= count($certificados) ?></span>
                    <span class="text-[10px] text-blue-200 font-medium uppercase tracking-wider">Registros</span>
                </div>
            </div>
        </div>

        <?php if ($errorMsg): ?>
            <!-- Mensaje de Error -->
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
                <div class="flex items-center">
                    <span class="text-red-500 text-xl font-bold mr-3">⚠️</span>
                    <p class="text-sm text-red-700 font-medium"><?= htmlspecialchars($errorMsg) ?></p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Tabla de Resultados -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-800 text-slate-200 font-semibold tracking-wide border-b border-slate-700">
                            <th class="py-3.5 px-4">Código / Documento</th>
                            <th class="py-3.5 px-4">Estudiante</th>
                            <th class="py-3.5 px-4">Programa e Institución</th>
                            <th class="py-3.5 px-4">Promoción / Fechas</th>
                            <th class="py-3.5 px-4">Expedición</th>
                            <th class="py-3.5 px-4 min-w-[220px]">Firmantes Autorizados</th>
                            <th class="py-3.5 px-4 text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (empty($certificados)): ?>
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400 font-medium">
                                    No se encontraron certificados registrados.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($certificados as $row): ?>
                                <tr class="hover:bg-slate-50/80 transition duration-150">
                                    <!-- Código y Título -->
                                    <td class="py-3 px-4">
                                        <span class="font-mono font-bold text-blue-900 bg-blue-50 border border-blue-200 px-2 py-0.5 rounded block w-fit mb-1">
                                            <?= htmlspecialchars($row['codigo_verificacion']) ?>
                                        </span>
                                        <span class="text-slate-600 font-medium block">
                                            <?= htmlspecialchars($row['titulo_documento']) ?>
                                        </span>
                                    </td>

                                    <!-- Estudiante -->
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-slate-800 text-sm">
                                            <?= htmlspecialchars($row['estudiante']) ?>
                                        </div>
                                        <div class="text-slate-500 font-mono">
                                            <?= htmlspecialchars($row['documento_estudiante']) ?>
                                        </div>
                                    </td>

                                    <!-- Programa e Institución -->
                                    <td class="py-3 px-4">
                                        <div class="font-bold text-slate-800">
                                            <?= htmlspecialchars($row['programa']) ?>
                                        </div>
                                        <div class="text-slate-500">
                                            <?= htmlspecialchars($row['institucion']) ?>
                                        </div>
                                        <span class="inline-block mt-1 bg-slate-100 text-slate-600 font-medium text-[10px] px-2 py-0.5 rounded">
                                            ⏱️ <?= htmlspecialchars($row['intensidad_horaria']) ?> Horas
                                        </span>
                                    </td>

                                    <!-- Promoción -->
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-slate-700">
                                            <?= htmlspecialchars($row['nombre_promocion']) ?>
                                        </div>
                                        <div class="text-slate-400 text-[11px] mt-0.5">
                                            <?= htmlspecialchars($row['fecha_inicio']) ?> &rarr; <?= htmlspecialchars($row['fecha_fin']) ?>
                                        </div>
                                    </td>

                                    <!-- Expedición -->
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <div class="text-slate-700 font-medium">
                                            <?= htmlspecialchars($row['ciudad_expedicion']) ?>
                                        </div>
                                        <div class="text-slate-400">
                                            <?= htmlspecialchars($row['fecha_expedicion']) ?>
                                        </div>
                                    </td>

                                    <!-- Firmantes -->
                                    <td class="py-3 px-4">
                                        <div class="space-y-1">
                                            <?php 
                                                $firmantesList = explode(' / ', $row['firmantes']);
                                                foreach ($firmantesList as $firmante): 
                                            ?>
                                                <div class="flex items-center text-slate-600">
                                                    <span class="text-blue-600 mr-1.5 font-bold">•</span>
                                                    <span><?= htmlspecialchars($firmante) ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </td>

                                    <!-- Acción PDF -->
                                    <td class="py-3 px-4 text-center whitespace-nowrap">
                                        <a href="../gestor/ver_pdf.php?code=<?= urlencode($row['codigo_verificacion']) ?>" 
                                           target="_blank" 
                                           class="inline-flex items-center space-x-1 bg-slate-900 hover:bg-slate-800 text-white font-medium px-3 py-1.5 rounded-lg text-xs transition shadow-sm">
                                            <span>📄 Ver PDF</span>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-2">
            <p>Sistema de Certificados Académicos &copy; 2026. Todos los derechos reservados.</p>
            <p class="text-slate-400">Motor de Renderizado FPDF &amp; Arquitectura MySQL 3FN</p>
        </div>
    </footer>

</body>
</html>
