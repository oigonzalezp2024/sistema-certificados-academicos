<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador de Certificados Académicos</title>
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
                <a href="index.php" class="hover:text-blue-200 transition flex items-center gap-1">
                    <span>&larr;</span> Volver al Inicio
                </a>
                <a href="buscar.php" class="hover:text-blue-200 transition">Buscar por Cédula</a>
            </nav>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="max-w-4xl mx-auto px-4 py-10 flex-1 w-full">
        <div class="bg-white rounded-xl shadow-md border border-slate-200 overflow-hidden">
            <div class="bg-slate-900 px-6 py-4 text-white">
                <h2 class="text-xl font-bold">Emisión de Certificado Académico</h2>
                <p class="text-slate-300 text-sm">Ingrese los datos del estudiante y seleccione el programa académico.</p>
            </div>

            <!-- Formulario -->
            <form id="formCertificado" class="p-6 space-y-6">
                <!-- Datos del Estudiante -->
                <div>
                    <h3 class="text-base font-semibold text-slate-800 border-b pb-2 mb-4">1. Datos del Estudiante</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Tipo Documento</label>
                            <select id="tipo_doc" required class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                                <option value="C.C.">C.C. (Cédula de Ciudadanía)</option>
                                <option value="C.E.">C.E. (Cédula de Extranjería)</option>
                                <option value="Pasaporte">Pasaporte</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Número de Documento</label>
                            <input type="text" id="num_doc" required placeholder="Ej: 1090123456" class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Nombre Completo</label>
                            <input type="text" id="nombre_estudiante" required placeholder="Ej: Óscar Iván González Peña" class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <!-- Programa y Fechas -->
                <div>
                    <h3 class="text-base font-semibold text-slate-800 border-b pb-2 mb-4">2. Detalle Académico</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Programa Académico</label>
                            <select id="programa_id" required class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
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

                <!-- Expedición y Firmas -->
                <div>
                    <h3 class="text-base font-semibold text-slate-800 border-b pb-2 mb-4">3. Expedición y Firmas Autorizadas</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Ciudad de Expedición</label>
                            <input type="text" id="ciudad" value="Cúcuta" class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1">Fecha de Expedición</label>
                            <input type="date" id="fecha_expedicion" required class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <label class="block text-xs font-bold text-slate-600 mb-2">Firmantes Autorizados en el Documento:</label>
                    <div id="contenedor_firmas" class="flex flex-col sm:flex-row gap-4">
                        <span class="text-xs text-slate-400 italic">Cargando firmantes autorizados...</span>
                    </div>
                </div>

                <!-- Botones y Alertas -->
                <div id="alertBox" class="hidden p-4 rounded-lg text-sm"></div>

                <div class="flex justify-end pt-4 border-t">
                    <button type="submit" id="btnSubmit" class="bg-blue-900 hover:bg-blue-800 text-white font-medium px-6 py-2.5 rounded-lg text-sm shadow transition">
                        Emitir Certificado y Generar PDF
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
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('fecha_expedicion').valueAsDate = new Date();

            const API_URL = './api';

            // 1. Cargar la lista de programas
            const cargarProgramas = async () => {
                const select = document.getElementById('programa_id');
                try {
                    const res = await fetch(`${API_URL}/obtener_programas.php`);
                    if (!res.ok) throw new Error(`Status ${res.status}`);
                    
                    const result = await res.json();

                    if (result.success && result.data && result.data.length > 0) {
                        select.innerHTML = '<option value="">Seleccione un programa...</option>' +
                            result.data.map(p => `
                                <option value="${p.id}">
                                    ${p.nombre} (${p.intensidad_horaria || 0}h)
                                </option>
                            `).join('');
                    } else {
                        select.innerHTML = '<option value="">No hay programas disponibles</option>';
                    }
                } catch (error) {
                    console.error('Error al cargar programas:', error);
                    select.innerHTML = '<option value="">Error al cargar programas</option>';
                }
            };

            // 2. Cargar firmantes autorizados (Autoridades)
            const cargarFirmas = async () => {
                const contenedor = document.getElementById('contenedor_firmas');
                try {
                    const res = await fetch(`${API_URL}/obtener_firmas.php`);
                    if (!res.ok) throw new Error(`HTTP Error Status: ${res.status}`);

                    const result = await res.json();

                    if (result.success && result.data && result.data.length > 0) {
                        contenedor.innerHTML = result.data.map(f => `
                            <label class="flex items-center space-x-2 text-sm bg-slate-50 p-3 rounded-lg border w-full cursor-pointer hover:bg-slate-100 transition">
                                <input type="checkbox" name="firmas" value="${f.id}" checked class="rounded text-blue-600 focus:ring-blue-500">
                                <span>${f.nombre} (${f.cargo || 'Autorizado'})</span>
                            </label>
                        `).join('');
                    } else {
                        contenedor.innerHTML = '<span class="text-xs text-slate-500">No hay autoridades autorizadas en la base de datos.</span>';
                    }
                } catch (error) {
                    console.error('Error al cargar firmas:', error);
                    contenedor.innerHTML = `<span class="text-xs text-red-500">Error al cargar firmantes autorizados (${error.message}).</span>`;
                }
            };

            // Inicializar llamadas a la API
            cargarProgramas();
            cargarFirmas();

            // 3. Manejo del formulario
            document.getElementById('formCertificado').addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const btn = document.getElementById('btnSubmit');
                const alertBox = document.getElementById('alertBox');
                btn.disabled = true;
                btn.textContent = 'Procesando...';

                const firmasChecked = Array.from(document.querySelectorAll('input[name="firmas"]:checked')).map(cb => parseInt(cb.value));

                if (firmasChecked.length === 0) {
                    alertBox.classList.remove('hidden', 'bg-green-100', 'text-green-700');
                    alertBox.classList.add('bg-red-100', 'text-red-700');
                    alertBox.textContent = 'Debe seleccionar al menos una firma autorizada.';
                    btn.disabled = false;
                    btn.textContent = 'Emitir Certificado y Generar PDF';
                    return;
                }

                const payload = {
                    estudiante: {
                        tipo_documento: document.getElementById('tipo_doc').value,
                        numero_documento: document.getElementById('num_doc').value.trim(),
                        nombre_completo: document.getElementById('nombre_estudiante').value.trim()
                    },
                    programa_id: parseInt(document.getElementById('programa_id').value),
                    programa: {
                        fecha_inicio: document.getElementById('fecha_inicio').value,
                        fecha_fin: document.getElementById('fecha_fin').value
                    },
                    expedicion: {
                        ciudad: document.getElementById('ciudad').value.trim(),
                        pais: "Colombia",
                        fecha_expedicion: document.getElementById('fecha_expedicion').value
                    },
                    documento: {
                        titulo: "CERTIFICADO ACADÉMICO"
                    },
                    firmas_ids: firmasChecked
                };

                try {
                    const response = await fetch(`${API_URL}/crear_certificado.php`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    });

                    const result = await response.json();

                    alertBox.classList.remove('hidden', 'bg-red-100', 'text-red-700', 'bg-green-100', 'text-green-700');

                    if (result.success) {
                        alertBox.classList.add('bg-green-100', 'text-green-700');
                        const pdfUrl = `ver_pdf.php?code=${result.codigo_verificacion}`;

                        alertBox.innerHTML = `
                            <strong>¡Éxito!</strong> ${result.message}<br>
                            Código de verificación generado: <strong>${result.codigo_verificacion}</strong><br>
                            <a href="${pdfUrl}" target="_blank" rel="noopener noreferrer" class="underline font-bold mt-2 inline-block text-blue-900 hover:text-blue-700">
                                📄 Abrir / Descargar PDF Certificado
                            </a>
                        `;
                    } else {
                        alertBox.classList.add('bg-red-100', 'text-red-700');
                        alertBox.textContent = result.message || 'Ocurrió un error inesperado.';
                    }
                } catch (error) {
                    console.error('Error en submit:', error);
                    alertBox.classList.remove('hidden');
                    alertBox.classList.add('bg-red-100', 'text-red-700');
                    alertBox.textContent = 'Error de conexión con el servidor.';
                } finally {
                    btn.disabled = false;
                    btn.textContent = 'Emitir Certificado y Generar PDF';
                }
            });
        });
    </script>
</body>
</html>
