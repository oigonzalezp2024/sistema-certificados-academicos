<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Certificados</title>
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
                <a href="crear.php" class="hover:text-blue-200 transition">Emitir Nuevo</a>
            </nav>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="max-w-3xl mx-auto px-4 py-10 flex-1 w-full space-y-6">
        
        <!-- Tarjeta de Búsqueda -->
        <div class="bg-white rounded-xl shadow-md border border-slate-200 overflow-hidden">
            <div class="bg-slate-900 px-6 py-4 text-white">
                <h2 class="text-xl font-bold">Consulta e Identificación de Certificados</h2>
                <p class="text-slate-300 text-sm">Ingrese el número de documento del estudiante para ver sus títulos expedidos.</p>
            </div>

            <form id="formBuscar" class="p-6 flex gap-4">
                <div class="flex-1">
                    <label for="documento" class="block text-xs font-bold text-slate-600 mb-1">Número de Documento / Cédula</label>
                    <input type="text" id="documento" required placeholder="Ej: 1090123456" class="w-full border rounded-lg p-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div class="flex items-end">
                    <button type="submit" id="btnBuscar" class="bg-blue-900 hover:bg-blue-800 text-white font-medium px-6 py-2.5 rounded-lg text-sm shadow transition">
                        Buscar
                    </button>
                </div>
            </form>
        </div>

        <!-- Alertas y Mensajes de Estado -->
        <div id="alertBox" class="hidden p-4 rounded-lg text-sm"></div>

        <!-- Contenedor de Resultados -->
        <div id="resultadoBox" class="hidden bg-white rounded-xl shadow-md border border-slate-200 p-6 space-y-4">
            <div class="border-b pb-3">
                <span class="text-xs uppercase tracking-wider text-slate-400 font-bold">Estudiante</span>
                <h3 id="resNombre" class="text-xl font-bold text-slate-800"></h3>
                <p id="resDocumento" class="text-sm text-slate-500"></p>
            </div>

            <h4 class="text-sm font-bold text-slate-700">Certificados Registrados:</h4>
            <div id="listaCertificados" class="space-y-3"></div>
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
        document.getElementById('formBuscar').addEventListener('submit', async (e) => {
            e.preventDefault();

            const doc = document.getElementById('documento').value.trim();
            const btn = document.getElementById('btnBuscar');
            const alertBox = document.getElementById('alertBox');
            const resultadoBox = document.getElementById('resultadoBox');
            const listaCertificados = document.getElementById('listaCertificados');

            btn.disabled = true;
            btn.textContent = 'Buscando...';
            alertBox.classList.add('hidden');
            resultadoBox.classList.add('hidden');

            try {
                const response = await fetch(`api/buscar_certificados.php?documento=${encodeURIComponent(doc)}`);
                const result = await response.json();

                if (result.success) {
                    document.getElementById('resNombre').textContent = result.estudiante.nombre_completo;
                    document.getElementById('resDocumento').textContent = `${result.estudiante.tipo_documento} ${result.estudiante.numero_documento}`;

                    listaCertificados.innerHTML = '';

                    if (result.certificados.length === 0) {
                        listaCertificados.innerHTML = '<p class="text-sm text-slate-500 italic">El estudiante existe pero no posee certificados expedidos.</p>';
                    } else {
                        // AQUÍ ESTABA EL ERROR: Faltaba inicializar el ciclo forEach
                        result.certificados.forEach(cert => {
                            const card = document.createElement('div');
                            card.className = 'flex items-center justify-between p-4 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 transition';
                            
                            card.innerHTML = `
                                <div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs font-bold text-blue-900 bg-blue-100 px-2 py-0.5 rounded">${cert.codigo_verificacion}</span>
                                        <span class="text-xs text-slate-400">Expedido el ${cert.fecha_expedicion}</span>
                                    </div>
                                    <h4 class="font-bold text-slate-800 mt-1">${cert.programa}</h4>
                                    <p class="text-xs text-slate-500">Intensidad: ${cert.intensidad_horaria} horas</p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <a href="editar.php?code=${encodeURIComponent(cert.codigo_verificacion)}" class="inline-flex items-center text-xs bg-amber-100 hover:bg-amber-200 text-amber-900 font-bold px-3 py-2 rounded-lg transition border border-amber-300">
                                        ✏️ Editar
                                    </a>
                                    <a href="${cert.pdf_url}" target="_blank" class="inline-flex items-center text-xs bg-blue-900 hover:bg-blue-800 text-white font-medium px-4 py-2 rounded-lg transition shadow">
                                        📄 Ver PDF
                                    </a>
                                </div>
                            `;
                            listaCertificados.appendChild(card);
                        });
                    }

                    resultadoBox.classList.remove('hidden');
                } else {
                    alertBox.className = 'p-4 rounded-lg text-sm bg-red-100 text-red-700';
                    alertBox.textContent = result.message || 'No se encontraron resultados.';
                    alertBox.classList.remove('hidden');
                }
            } catch (error) {
                alertBox.className = 'p-4 rounded-lg text-sm bg-red-100 text-red-700';
                alertBox.textContent = 'Error de conexión con el servidor.';
                alertBox.classList.remove('hidden');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Buscar';
            }
        });
    </script>
</body>
</html>
