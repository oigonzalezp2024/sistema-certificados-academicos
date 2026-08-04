<?php
// editar.php
$codigoVerificacion = $_GET['code'] ?? $_GET['codigo'] ?? $_GET['codigo_verificacion'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Certificado Académico</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen text-slate-800 flex flex-col justify-between">

    <!-- Navegación Superior -->
    <header class="bg-blue-900 text-white shadow-md">
        <div class="max-w-6xl mx-auto px-6 py-4 flex flex-wrap justify-between items-center gap-4">
            <a href="index.php" class="flex items-center space-x-3 group">
                <div class="bg-white text-blue-900 font-black px-3 py-1.5 rounded-lg text-lg tracking-wider shadow group-hover:bg-blue-100 transition">
                    CERT
                </div>
                <div>
                    <h1 class="font-bold text-lg leading-tight">Sistema de Certificación Académica</h1>
                    <p class="text-xs text-blue-200">Plataforma de emisión y validación de títulos</p>
                </div>
            </a>

            <nav class="flex items-center space-x-4 text-sm font-medium">
                <a href="buscar.php" class="hover:text-blue-200 transition flex items-center gap-1">
                    <span>&larr;</span> Volver a Búsqueda
                </a>
            </nav>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="max-w-4xl mx-auto px-4 py-10 flex-1 w-full">
        <div class="bg-white rounded-xl shadow-md border border-slate-200 overflow-hidden">
            <div class="bg-slate-900 px-6 py-4 text-white flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold">Modificación de Certificado Académico</h2>
                    <p class="text-slate-300 text-sm">Edición de datos concretos del registro.</p>
                </div>
                <span id="badgeCodigo" class="text-xs font-mono font-bold bg-blue-800 text-blue-200 px-3 py-1 rounded-md border border-blue-700">
                    <?= htmlspecialchars($codigoVerificacion) ?>
                </span>
            </div>

            <!-- Formulario de Edición -->
            <form id="formEditarCertificado" class="p-6 space-y-6">
                <input type="hidden" id="codigo_verificacion" value="<?= htmlspecialchars($codigoVerificacion) ?>">

                <!-- 1. Datos del Estudiante -->
                <div>
                    <h3 class="text-base font-semibold text-slate-800 border-b pb-2 mb-4">1. Datos del Estudiante</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Tipo Documento</label>
                            <select id="tipo_doc" required class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 bg-white">
                                <option value="C.C.">C.C. (Cédula de Ciudadanía)</option>
                                <option value="C.E.">C.E. (Cédula de Extranjería)</option>
                                <option value="Pasaporte">Pasaporte</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Número de Documento</label>
                            <input type="text" id="num_doc" required class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nombre Completo</label>
                            <input type="text" id="nombre_estudiante" required class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <!-- 2. Detalle Académico -->
                <div>
                    <h3 class="text-base font-semibold text-slate-800 border-b pb-2 mb-4">2. Detalle Académico</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Programa Académico</label>
                            <select id="programa_id" required class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 bg-white">
                                <option value="">Cargando programas...</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Fecha de Inicio</label>
                            <input type="date" id="fecha_inicio" required class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Fecha de Finalización</label>
                            <input type="date" id="fecha_fin" required class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <!-- 3. Firmantes del Certificado -->
                <div>
                    <h3 class="text-base font-semibold text-slate-800 border-b pb-2 mb-4">3. Firmantes del Certificado</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Firmante 1 (Principal)</label>
                            <select id="firmante_1" required class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 bg-white">
                                <option value="">Cargando autoridades...</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Firmante 2 (Opcional/Secundario)</label>
                            <select id="firmante_2" class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 bg-white">
                                <option value="">Sin segundo firmante</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- 4. Expedición -->
                <div>
                    <h3 class="text-base font-semibold text-slate-800 border-b pb-2 mb-4">4. Datos de Expedición</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Ciudad de Expedición</label>
                            <input type="text" id="ciudad" required class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Fecha de Expedición</label>
                            <input type="date" id="fecha_expedicion" required class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <!-- Mensajes de Estado -->
                <div id="alertBox" class="hidden p-4 rounded-lg text-sm"></div>

                <!-- Botones de Acción -->
                <div class="flex justify-between items-center pt-4 border-t">
                    <a id="btnVerPdf" href="#" target="_blank" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold px-4 py-2.5 rounded-lg border transition">
                        📄 Vista Previa PDF
                    </a>
                    <button type="submit" id="btnSubmit" class="bg-blue-900 hover:bg-blue-800 text-white font-medium px-6 py-2.5 rounded-lg text-sm shadow transition">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-500">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-2">
            <p>Sistema de Certificados Académicos &copy; 2026. Todos los derechos reservados.</p>
            <p class="text-slate-400">Motor de Renderizado FPDF &amp; Arquitectura MySQL 3FN</p>
        </div>
    </footer>

<script>
    document.addEventListener('DOMContentLoaded', async () => {
        const API_URL = './api';
        const codigo = document.getElementById('codigo_verificacion').value.trim();
        const alertBox = document.getElementById('alertBox');
        const btnPdf = document.getElementById('btnVerPdf');
        const form = document.getElementById('formEditarCertificado');
        const btnSubmit = document.getElementById('btnSubmit');

        const normalizarFecha = (fechaStr) => {
            if (!fechaStr) return '';
            if (/^\d{4}-\d{2}-\d{2}$/.test(fechaStr)) return fechaStr;
            const d = new Date(fechaStr);
            return !isNaN(d.getTime()) ? d.toISOString().split('T')[0] : '';
        };

        if (btnPdf) {
            btnPdf.href = codigo ? `ver_pdf.php?code=${encodeURIComponent(codigo)}` : '#';
        }

        // 1. Obtener lista completa de programas
        const obtenerProgramas = async () => {
            const select = document.getElementById('programa_id');
            try {
                const res = await fetch(`${API_URL}/obtener_programas.php`);
                const result = await res.json();

                if (result.success && Array.isArray(result.data) && result.data.length > 0) {
                    select.innerHTML = '<option value="">Seleccione un programa...</option>' +
                        result.data.map(p => `
                            <option value="${p.id}">
                                ${p.nombre} (${p.intensidad_horaria || 0}h)
                            </option>
                        `).join('');
                } else {
                    select.innerHTML = '<option value="">No hay programas disponibles</option>';
                }
            } catch (e) {
                console.error('Error al obtener programas:', e);
                select.innerHTML = '<option value="">Error al cargar programas</option>';
            }
        };

        // 2. Obtener lista completa de autoridades/firmantes
        const obtenerAutoridades = async () => {
            const f1 = document.getElementById('firmante_1');
            const f2 = document.getElementById('firmante_2');
            try {
                const res = await fetch(`${API_URL}/obtener_autoridades.php`);
                const result = await res.json();

                if (result.success && Array.isArray(result.data)) {
                    const opts = result.data.map(a => `<option value="${a.id}">${a.nombre} - ${a.cargo}</option>`).join('');
                    f1.innerHTML = '<option value="">Seleccione Firmante 1...</option>' + opts;
                    f2.innerHTML = '<option value="">Sin segundo firmante</option>' + opts;
                }
            } catch (e) {
                console.error('Error al obtener autoridades:', e);
            }
        };

        // Esperar a que los desplegables estén completamente construidos
        await obtenerProgramas();
        await obtenerAutoridades();

        // 3. Cargar información del certificado por código e inyectar valores
        if (codigo) {
            try {
                const response = await fetch(`${API_URL}/buscar_certificado_por_codigo.php?codigo=${encodeURIComponent(codigo)}`);
                const result = await response.json();

                if (result.success && result.data) {
                    const cert = result.data;
                    console.log("Datos del certificado recibidos:", cert);

                    // Estudiante
                    document.getElementById('tipo_doc').value = cert.estudiante?.tipo_documento || cert.tipo_documento || 'C.C.';
                    document.getElementById('num_doc').value = cert.estudiante?.numero_documento || cert.numero_documento || '';
                    document.getElementById('nombre_estudiante').value = cert.estudiante?.nombre_completo || cert.estudiante_nombre || '';

                    // Programa
                    const promocionId = cert.promocion_id ?? cert.programa?.id ?? cert.programa_id;
                    if (promocionId !== undefined && promocionId !== null) {
                        document.getElementById('programa_id').value = String(promocionId);
                    }

                    // Fechas
                    const fInicio = cert.programa?.fecha_inicio || cert.promocion_fecha_inicio;
                    const fFin = cert.programa?.fecha_fin || cert.promocion_fecha_fin;
                    const fExpedicion = cert.expedicion?.fecha_expedicion || cert.fecha_expedicion;

                    document.getElementById('fecha_inicio').value = normalizarFecha(fInicio);
                    document.getElementById('fecha_fin').value = normalizarFecha(fFin);
                    document.getElementById('fecha_expedicion').value = normalizarFecha(fExpedicion);

                    // Expedición
                    document.getElementById('ciudad').value = cert.expedicion?.ciudad || cert.ciudad_expedicion || '';

                    // Mapeo exhaustivo de Firmantes
                    let listaFirmantes = cert.firmantes || cert.firmas || cert.autoridades || [];
                    
                    // Si viene como objeto directo tipo { firmante_1: ID, firmante_2: ID }
                    if (!Array.isArray(listaFirmantes) && typeof cert === 'object') {
                        if (cert.firmante_1_id || cert.firmante_1) listaFirmantes = [cert.firmante_1_id || cert.firmante_1, cert.firmante_2_id || cert.firmante_2];
                    }

                    if (Array.isArray(listaFirmantes) && listaFirmantes.length > 0) {
                        // Extraer ID de la primera posición
                        const item1 = listaFirmantes[0];
                        const id1 = (typeof item1 === 'object' && item1 !== null) ? (item1.id ?? item1.autoridad_id ?? item1.firmante_id) : item1;
                        
                        if (id1 !== undefined && id1 !== null) {
                            document.getElementById('firmante_1').value = String(id1);
                        }

                        // Extraer ID de la segunda posición (si existe)
                        if (listaFirmantes.length > 1) {
                            const item2 = listaFirmantes[1];
                            const id2 = (typeof item2 === 'object' && item2 !== null) ? (item2.id ?? item2.autoridad_id ?? item2.firmante_id) : item2;
                            
                            if (id2 !== undefined && id2 !== null) {
                                document.getElementById('firmante_2').value = String(id2);
                            }
                        }
                    }

                } else {
                    alertBox.className = 'p-4 rounded-lg text-sm bg-red-100 text-red-700';
                    alertBox.textContent = result.message || 'No fue posible cargar la información del certificado.';
                    alertBox.classList.remove('hidden');
                }
            } catch (error) {
                console.error('Error al cargar datos del certificado:', error);
                alertBox.className = 'p-4 rounded-lg text-sm bg-red-100 text-red-700';
                alertBox.textContent = 'Error al comunicarse con la API de certificados.';
                alertBox.classList.remove('hidden');
            }
        }

        // 4. Envío del formulario
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            btnSubmit.disabled = true;
            btnSubmit.textContent = 'Guardando...';
            alertBox.classList.add('hidden');

            const firmante1 = document.getElementById('firmante_1').value;
            const firmante2 = document.getElementById('firmante_2').value;

            const firmantesArr = [];
            if (firmante1) firmantesArr.push(parseInt(firmante1, 10));
            if (firmante2 && firmante2 !== firmante1) firmantesArr.push(parseInt(firmante2, 10));

            const payload = {
                codigo_verificacion: codigo,
                estudiante: {
                    tipo_documento: document.getElementById('tipo_doc').value,
                    numero_documento: document.getElementById('num_doc').value.trim(),
                    nombre_completo: document.getElementById('nombre_estudiante').value.trim()
                },
                promocion_id: parseInt(document.getElementById('programa_id').value, 10),
                programa: {
                    fecha_inicio: document.getElementById('fecha_inicio').value,
                    fecha_fin: document.getElementById('fecha_fin').value
                },
                expedicion: {
                    ciudad: document.getElementById('ciudad').value.trim(),
                    fecha_expedicion: document.getElementById('fecha_expedicion').value
                },
                firmantes: firmantesArr
            };

            try {
                const response = await fetch(`${API_URL}/actualizar_certificado.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json; charset=utf-8' },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (result.success) {
                    alertBox.className = 'p-4 rounded-lg text-sm bg-green-100 text-green-800 font-medium';
                    alertBox.textContent = result.message || '¡Certificado actualizado exitosamente!';
                    alertBox.classList.remove('hidden');
                } else {
                    alertBox.className = 'p-4 rounded-lg text-sm bg-red-100 text-red-700 font-medium';
                    alertBox.textContent = result.message || 'Error al actualizar el certificado.';
                    alertBox.classList.remove('hidden');
                }
            } catch (err) {
                console.error('Error al procesar la actualización:', err);
                alertBox.className = 'p-4 rounded-lg text-sm bg-red-100 text-red-700 font-medium';
                alertBox.textContent = 'Error de comunicación con el servidor al guardar.';
                alertBox.classList.remove('hidden');
            } finally {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Guardar Cambios';
            }
        });
    });
</script>
</body>

</html>
