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
                <a href="../cargado/index.php" class="hover:text-blue-200 transition">Carga masiva</a>
                <a href="buscar.php" class="hover:text-blue-200 transition">Buscar por Cédula</a>
            </nav>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="max-w-4xl mx-auto px-4 py-10 flex-1 w-full">
        <div class="bg-white rounded-xl shadow-md border border-slate-200 overflow-hidden">
            <div class="bg-slate-900 px-6 py-4 text-white">
                <h2 class="text-xl font-bold">Emisión de Certificado Académico</h2>
                <p class="text-slate-300 text-sm">Ingrese los datos del estudiante y seleccione la cohorte correspondiente.</p>
            </div>

            <!-- Formulario -->
            <form id="formCertificado" class="p-6 space-y-6">
                <!-- Datos del Estudiante -->
                <div>
                    <h3 class="text-base font-semibold text-slate-800 border-b pb-2 mb-4">1. Datos del Estudiante</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1" for="tipo_doc">Tipo Documento</label>
                            <select id="tipo_doc" required class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                                <option value="C.C.">C.C. (Cédula de Ciudadanía)</option>
                                <option value="C.E.">C.E. (Cédula de Extranjería)</option>
                                <option value="Pasaporte">Pasaporte</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1" for="num_doc">Número de Documento</label>
                            <input type="text" id="num_doc" required placeholder="Ej: 1090123456" class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1" for="nombre_estudiante">Nombre Completo</label>
                            <input type="text" id="nombre_estudiante" required placeholder="Ej: Juan Pérez" class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                <!-- Detalle Académico (Cascada Programa -> Promoción) -->
                <div>
                    <h3 class="text-base font-semibold text-slate-800 border-b pb-2 mb-4">2. Detalle Académico</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1" for="programa_id">Programa Académico</label>
                            <select id="programa_id" required class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                                <option value="">Cargando programas...</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1" for="promocion_id">Promoción / Cohorte</label>
                            <select id="promocion_id" required disabled class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 disabled:bg-slate-100 disabled:text-slate-400">
                                <option value="">Primero seleccione un programa</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Expedición -->
                <div>
                    <h3 class="text-base font-semibold text-slate-800 border-b pb-2 mb-4">3. Expedición</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1" for="ciudad">Ciudad de Expedición</label>
                            <input type="text" id="ciudad" value="Cúcuta" class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 mb-1" for="fecha_expedicion">Fecha de Expedición</label>
                            <input type="date" id="fecha_expedicion" required class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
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
            const fechaExpedicionInput = document.getElementById('fecha_expedicion');
            if (fechaExpedicionInput) {
                fechaExpedicionInput.valueAsDate = new Date();
            }

            const API_URL = './api';
            const selectPrograma = document.getElementById('programa_id');
            const selectPromocion = document.getElementById('promocion_id');
            const alertBox = document.getElementById('alertBox');
            const formCertificado = document.getElementById('formCertificado');
            const btnSubmit = document.getElementById('btnSubmit');

            // Helper para mostrar alertas
            const mostrarAlerta = (mensaje, esError = false) => {
                alertBox.className = 'p-4 rounded-lg text-sm';
                if (esError) {
                    alertBox.classList.add('bg-red-100', 'text-red-700');
                } else {
                    alertBox.classList.add('bg-green-100', 'text-green-700');
                }
                alertBox.innerHTML = mensaje;
            };

            // 1. Cargar programas
            const cargarProgramas = async () => {
                try {
                    const res = await fetch(`${API_URL}/obtener_programas.php`);
                    if (!res.ok) throw new Error(`Status ${res.status}`);
                    
                    const result = await res.json();

                    if (result.success && result.data && result.data.length > 0) {
                        selectPrograma.innerHTML = '<option value="">Seleccione un programa...</option>' +
                            result.data.map(p => `
                                <option value="${p.id}">
                                    ${p.nombre} (${p.intensidad_horaria || 0}h)
                                </option>
                            `).join('');
                    } else {
                        selectPrograma.innerHTML = '<option value="">No hay programas disponibles</option>';
                    }
                } catch (error) {
                    console.error('Error al cargar programas:', error);
                    selectPrograma.innerHTML = '<option value="">Error al cargar programas</option>';
                }
            };

            // 2. Cargar promociones dinámicamente al cambiar el programa
            selectPrograma.addEventListener('change', async (e) => {
                const programaId = e.target.value;

                if (!programaId) {
                    selectPromocion.innerHTML = '<option value="">Primero seleccione un programa</option>';
                    selectPromocion.disabled = true;
                    return;
                }

                selectPromocion.disabled = true;
                selectPromocion.innerHTML = '<option value="">Cargando promociones...</option>';

                try {
                    const res = await fetch(`${API_URL}/obtener_promociones.php?programa_id=${encodeURIComponent(programaId)}`);
                    if (!res.ok) throw new Error(`Status ${res.status}`);

                    const result = await res.json();

                    if (result.success && result.data && result.data.length > 0) {
                        selectPromocion.innerHTML = '<option value="">Seleccione una promoción...</option>' +
                            result.data.map(prom => `
                                <option value="${prom.id}">
                                    ${prom.codigo_promocion} (${prom.fecha_inicio} al ${prom.fecha_fin})
                                </option>
                            `).join('');
                        selectPromocion.disabled = false;
                    } else {
                        selectPromocion.innerHTML = '<option value="">No hay promociones registradas para este programa</option>';
                    }
                } catch (error) {
                    console.error('Error al cargar promociones:', error);
                    selectPromocion.innerHTML = '<option value="">Error al obtener promociones</option>';
                }
            });

            // Inicialización
            cargarProgramas();

            // 3. Enviar Formulario
            formCertificado.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                btnSubmit.disabled = true;
                btnSubmit.textContent = 'Procesando...';

                const payload = {
                    estudiante: {
                        tipo_documento: document.getElementById('tipo_doc').value,
                        numero_documento: document.getElementById('num_doc').value.trim(),
                        nombre_completo: document.getElementById('nombre_estudiante').value.trim()
                    },
                    promocion_id: parseInt(selectPromocion.value, 10),
                    expedicion: {
                        ciudad: document.getElementById('ciudad').value.trim(),
                        pais: "Colombia",
                        fecha_expedicion: fechaExpedicionInput.value
                    },
                    documento: {
                        titulo: "CERTIFICADO ACADÉMICO"
                    }
                };

                try {
                    const response = await fetch(`${API_URL}/crear_certificado.php`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    });

                    const result = await response.json();

                    if (result.success) {
                        const pdfUrl = `ver_pdf.php?code=${encodeURIComponent(result.codigo_verificacion)}`;
                        const contenidoExito = `
                            <strong>¡Éxito!</strong> ${result.message}<br>
                            Código de verificación generado: <strong>${result.codigo_verificacion}</strong><br>
                            <a href="${pdfUrl}" target="_blank" rel="noopener noreferrer" class="underline font-bold mt-2 inline-block text-blue-900 hover:text-blue-700">
                                📄 Abrir / Descargar PDF Certificado
                            </a>
                        `;
                        mostrarAlerta(contenidoExito, false);
                    } else {
                        mostrarAlerta(result.message || 'Ocurrió un error inesperado.', true);
                    }
                } catch (error) {
                    console.error('Error en submit:', error);
                    mostrarAlerta('Error de conexión con el servidor.', true);
                } finally {
                    btnSubmit.disabled = false;
                    btnSubmit.textContent = 'Emitir Certificado y Generar PDF';
                }
            });
        });
    </script>
</body>
</html>
