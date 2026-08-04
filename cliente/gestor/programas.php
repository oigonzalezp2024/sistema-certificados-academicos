<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Programas Académicos</title>
    <!-- Tailwind CSS -->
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

            <nav class="flex items-center space-x-5 text-sm font-medium">
                <a href="index.php" class="inline-flex items-center space-x-2 text-blue-200 hover:text-white transition">
                    <span>&larr;</span>
                    <span>Volver al Home</span>
                </a>
            </nav>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="max-w-6xl mx-auto px-6 py-10 flex-1 w-full space-y-6">

        <!-- Encabezado de la Sección -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Programas Académicos</h2>
                <p class="text-xs md:text-sm text-slate-500">Gestión de la oferta académica y definición de intensidades horarias</p>
            </div>
            <button id="btnNuevoPrograma" class="bg-blue-900 hover:bg-blue-800 text-white font-medium px-5 py-2.5 rounded-lg text-sm shadow transition flex items-center justify-center space-x-2 self-start md:self-auto">
                <span class="text-lg font-bold leading-none">+</span>
                <span>Nuevo Programa</span>
            </button>
        </div>

        <!-- Contenedor de Alertas Globales -->
        <div id="globalAlert"></div>

        <!-- Tabla de Datos -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-900 text-slate-200 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4 font-semibold">ID</th>
                            <th class="px-6 py-4 font-semibold">Nombre del Programa</th>
                            <th class="px-6 py-4 font-semibold">Intensidad Horaria</th>
                            <th class="px-6 py-4 font-semibold">Institución</th>
                            <th class="px-6 py-4 font-semibold text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyProgramas" class="divide-y divide-slate-200">
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-400">
                                Cargando oferta académica...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-500">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-2">
            <p>Sistema de Certificados Académicos &copy; 2026. Todos los derechos reservados.</p>
            <p class="text-slate-400">Motor de Renderizado FPDF &amp; Arquitectura MySQL 3FN</p>
        </div>
    </footer>

    <!-- Modal Formulario (Crear / Editar) -->
    <div id="modalPrograma" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden border border-slate-200 transform transition-all">
            <div class="bg-slate-900 px-6 py-4 text-white flex justify-between items-center">
                <h3 id="modalProgramaTitle" class="font-bold text-base">Crear Programa Académico</h3>
                <button type="button" class="btnCerrarModal text-slate-400 hover:text-white text-lg font-bold">&times;</button>
            </div>
            
            <form id="formPrograma" class="p-6 space-y-4">
                <div id="formAlert"></div>
                
                <input type="hidden" id="programa_id" value="">

                <div>
                    <label for="institucion_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Institución <span class="text-red-500">*</span>
                    </label>
                    <select id="institucion_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="">Cargando instituciones...</option>
                    </select>
                </div>

                <div>
                    <label for="nombre" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Nombre del Programa <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nombre" required placeholder="Ej: Especialización en Software" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label for="intensidad_horaria" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Intensidad Horaria (Horas) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="intensidad_horaria" min="1" required placeholder="Ej: 120" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div class="pt-2 flex justify-end space-x-3">
                    <button type="button" class="btnCerrarModal px-4 py-2 text-xs font-medium text-slate-600 hover:bg-slate-100 rounded-lg transition">Cancelar</button>
                    <button type="submit" id="btnGuardar" class="bg-blue-900 hover:bg-blue-800 text-white font-medium px-4 py-2 rounded-lg text-xs shadow transition">
                        <span id="btnGuardarTexto">Guardar Programa</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Confirmar Eliminación -->
    <div id="modalEliminar" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm overflow-hidden border border-slate-200">
            <div class="bg-red-600 px-6 py-4 text-white flex justify-between items-center">
                <h3 class="font-bold text-base">Confirmar Eliminación</h3>
                <button type="button" class="btnCerrarEliminar text-red-200 hover:text-white text-lg font-bold">&times;</button>
            </div>
            <div class="p-6 space-y-4">
                <p class="text-sm text-slate-600 leading-relaxed">
                    ¿Está seguro de que desea eliminar el programa <strong id="nombreProgramaEliminar" class="text-slate-900"></strong>?
                </p>
                <p class="text-xs text-slate-400">Esta acción no se puede deshacer y fallará si existen certificados vinculados.</p>
                <div class="pt-2 flex justify-end space-x-3">
                    <button type="button" class="btnCerrarEliminar px-4 py-2 text-xs font-medium text-slate-600 hover:bg-slate-100 rounded-lg transition">Cancelar</button>
                    <button type="button" id="btnConfirmarEliminar" class="bg-red-600 hover:bg-red-700 text-white font-medium px-4 py-2 rounded-lg text-xs shadow transition">
                        Eliminar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modalEl = document.getElementById('modalPrograma');
            const modalEliminarEl = document.getElementById('modalEliminar');

            const form = document.getElementById('formPrograma');
            const btnGuardar = document.getElementById('btnGuardar');
            const btnGuardarTexto = document.getElementById('btnGuardarTexto');
            const btnNuevoPrograma = document.getElementById('btnNuevoPrograma');
            const modalTitle = document.getElementById('modalProgramaTitle');

            let programaIdAEliminar = null;
            let programasCache = [];

            const API_URL = './api';

            const toggleModal = (modal, show = true) => {
                if (show) modal.classList.remove('hidden');
                else modal.classList.add('hidden');
            };

            document.querySelectorAll('.btnCerrarModal').forEach(b => b.addEventListener('click', () => toggleModal(modalEl, false)));
            document.querySelectorAll('.btnCerrarEliminar').forEach(b => b.addEventListener('click', () => toggleModal(modalEliminarEl, false)));

            // 1. Cargar programas
            const cargarProgramas = async () => {
                const tbody = document.getElementById('tbodyProgramas');
                try {
                    const res = await fetch(`${API_URL}/obtener_programas.php`);
                    if (!res.ok) throw new Error(`HTTP Status ${res.status}`);
                    const result = await res.json();

                    if (result.success && result.data.length > 0) {
                        programasCache = result.data;
                        tbody.innerHTML = result.data.map(p => `
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 font-bold text-slate-400">#${p.id}</td>
                                <td class="px-6 py-4 font-semibold text-slate-800">${p.nombre}</td>
                                <td class="px-6 py-4">
                                    <span class="bg-blue-50 text-blue-800 text-xs font-medium px-2.5 py-1 rounded-full border border-blue-200">
                                        ${p.intensidad_horaria} Horas
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-500">${p.institucion_nombre || 'N/A'}</td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <button class="btn-editar font-medium text-blue-900 hover:text-blue-700 text-xs bg-blue-50 px-2.5 py-1.5 rounded-md border border-blue-200 transition" data-id="${p.id}">
                                        Editar
                                    </button>
                                    <button class="btn-eliminar font-medium text-red-700 hover:text-red-800 text-xs bg-red-50 px-2.5 py-1.5 rounded-md border border-red-200 transition" data-id="${p.id}" data-nombre="${p.nombre}">
                                        Eliminar
                                    </button>
                                </td>
                            </tr>
                        `).join('');
                    } else {
                        programasCache = [];
                        tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">No hay programas registrados en la base de datos.</td></tr>`;
                    }
                } catch (e) {
                    console.error("Error al cargar programas:", e);
                    tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-8 text-center text-red-500">Error al consultar los programas.</td></tr>`;
                }
            };

            // 2. Cargar instituciones
            const cargarInstituciones = async () => {
                const selectInst = document.getElementById('institucion_id');
                try {
                    const res = await fetch(`${API_URL}/obtener_instituciones.php`);
                    const result = await res.json();

                    if (result.success && result.data.length > 0) {
                        selectInst.innerHTML = '<option value="">Seleccione una institución...</option>' +
                            result.data.map(i => `<option value="${i.id}">${i.nombre}</option>`).join('');
                    } else {
                        selectInst.innerHTML = '<option value="">No hay instituciones disponibles</option>';
                    }
                } catch (e) {
                    selectInst.innerHTML = '<option value="">Error al cargar instituciones</option>';
                }
            };

            // Abrir Modal Crear
            btnNuevoPrograma.addEventListener('click', () => {
                form.reset();
                document.getElementById('programa_id').value = '';
                document.getElementById('formAlert').innerHTML = '';
                modalTitle.textContent = 'Crear Programa Académico';
                btnGuardarTexto.textContent = 'Guardar Programa';
                toggleModal(modalEl, true);
            });

            // Delegación de eventos Editar/Eliminar
            document.getElementById('tbodyProgramas').addEventListener('click', (e) => {
                const btnEditar = e.target.closest('.btn-editar');
                const btnEliminar = e.target.closest('.btn-eliminar');

                if (btnEditar) {
                    const id = parseInt(btnEditar.getAttribute('data-id'));
                    const programa = programasCache.find(p => p.id === id);

                    if (programa) {
                        document.getElementById('formAlert').innerHTML = '';
                        document.getElementById('programa_id').value = programa.id;
                        document.getElementById('institucion_id').value = programa.institucion_id;
                        document.getElementById('nombre').value = programa.nombre;
                        document.getElementById('intensidad_horaria').value = programa.intensidad_horaria;

                        modalTitle.textContent = 'Editar Programa Académico';
                        btnGuardarTexto.textContent = 'Actualizar Programa';
                        toggleModal(modalEl, true);
                    }
                }

                if (btnEliminar) {
                    programaIdAEliminar = parseInt(btnEliminar.getAttribute('data-id'));
                    document.getElementById('nombreProgramaEliminar').textContent = btnEliminar.getAttribute('data-nombre');
                    toggleModal(modalEliminarEl, true);
                }
            });

            // Submit Formulario
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formAlert = document.getElementById('formAlert');
                formAlert.innerHTML = '';

                const id = document.getElementById('programa_id').value;
                const isEdit = id !== '';

                const payload = {
                    id: isEdit ? parseInt(id) : undefined,
                    institucion_id: parseInt(document.getElementById('institucion_id').value) || 0,
                    nombre: document.getElementById('nombre').value.trim(),
                    intensidad_horaria: parseInt(document.getElementById('intensidad_horaria').value) || 0
                };

                btnGuardar.disabled = true;
                const endpoint = isEdit ? `${API_URL}/editar_programa.php` : `${API_URL}/crear_programa.php`;

                try {
                    const response = await fetch(endpoint, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    });

                    const result = await response.json();

                    if (result.success) {
                        toggleModal(modalEl, false);
                        form.reset();
                        mostrarAlertaGlobal('bg-green-100 text-green-800 border-green-200', result.message);
                        cargarProgramas();
                    } else {
                        formAlert.innerHTML = `<div class="p-3 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs">${result.message}</div>`;
                    }
                } catch (error) {
                    formAlert.innerHTML = `<div class="p-3 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs">Error de comunicación con el servidor.</div>`;
                } finally {
                    btnGuardar.disabled = false;
                }
            });

            // Confirmar Eliminación
            document.getElementById('btnConfirmarEliminar').addEventListener('click', async () => {
                if (!programaIdAEliminar) return;

                try {
                    const response = await fetch(`${API_URL}/eliminar_programa.php`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: programaIdAEliminar })
                    });

                    const result = await response.json();

                    if (result.success) {
                        toggleModal(modalEliminarEl, false);
                        mostrarAlertaGlobal('bg-green-100 text-green-800 border-green-200', result.message);
                        cargarProgramas();
                    } else {
                        mostrarAlertaGlobal('bg-red-100 text-red-800 border-red-200', result.message);
                    }
                } catch (error) {
                    mostrarAlertaGlobal('bg-red-100 text-red-800 border-red-200', 'Error al procesar la solicitud.');
                } finally {
                    programaIdAEliminar = null;
                }
            });

            const mostrarAlertaGlobal = (clasesColor, mensaje) => {
                const alertBox = document.getElementById('globalAlert');
                alertBox.innerHTML = `
                    <div class="p-4 rounded-xl border text-sm font-medium flex justify-between items-center ${clasesColor}">
                        <span>${mensaje}</span>
                        <button onclick="this.parentElement.remove()" class="text-xs font-bold px-2 py-1">&times;</button>
                    </div>
                `;
            };

            // Inicializar
            cargarProgramas();
            cargarInstituciones();
        });
    </script>
</body>

</html>