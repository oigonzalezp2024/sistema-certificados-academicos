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
                <a href="firmantes_promocion.php" class="inline-flex items-center space-x-2 text-blue-200 hover:text-white transition">
                    <span>Administración de firmantes</span>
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
                <p class="text-xs md:text-sm text-slate-500">Gestión de la oferta académica y definición de promociones / cohortes</p>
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
                            <th class="px-6 py-4 font-semibold">Promociones</th>
                            <th class="px-6 py-4 font-semibold text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyProgramas" class="divide-y divide-slate-200">
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-400">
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

    <!-- Modal Formulario Unificado -->
    <div id="modalPrograma" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-3xl overflow-hidden border border-slate-200 transform transition-all max-h-[90vh] flex flex-col">
            <div class="bg-slate-900 px-6 py-4 text-white flex justify-between items-center shrink-0">
                <h3 id="modalProgramaTitle" class="font-bold text-base">Programa Académico</h3>
                <button type="button" class="btnCerrarModal text-slate-400 hover:text-white text-lg font-bold">&times;</button>
            </div>
            
            <form id="formPrograma" class="p-6 space-y-6 overflow-y-auto flex-1">
                <div id="formAlert"></div>
                
                <input type="hidden" id="programa_id" value="">

                <!-- 1. Datos Principales del Programa -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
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
                </div>

                <hr class="border-slate-200">

                <!-- 2. Sección Gestor de Promociones -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">Promociones / Cohortes</h4>
                            <p class="text-xs text-slate-500">Añada o edite recursivamente las promociones pertenecientes a este programa</p>
                        </div>
                        <button type="button" id="btnAgregarPromocion" class="bg-slate-100 hover:bg-slate-200 text-blue-900 border border-slate-300 font-semibold px-3 py-1.5 rounded-lg text-xs transition flex items-center space-x-1">
                            <span>+ Añadir Promoción</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-12 gap-2 text-[11px] font-bold text-slate-500 uppercase tracking-wider px-3 mb-1">
                        <div class="col-span-5">Nombre Promoción</div>
                        <div class="col-span-3">Fecha Inicio</div>
                        <div class="col-span-3">Fecha Fin</div>
                        <div class="col-span-1 text-center">Acción</div>
                    </div>

                    <div id="contenedorPromociones" class="space-y-2">
                        <!-- Filas dinámicas -->
                    </div>
                </div>

                <div class="pt-4 flex justify-end space-x-3 shrink-0 border-t border-slate-100">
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
                <p class="text-xs text-slate-400">Esta acción no se puede deshacer y eliminará las referencias asociadas.</p>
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
        document.addEventListener('DOMContentLoaded', async () => {
            const modalEl = document.getElementById('modalPrograma');
            const modalEliminarEl = document.getElementById('modalEliminar');

            const form = document.getElementById('formPrograma');
            const btnGuardar = document.getElementById('btnGuardar');
            const btnGuardarTexto = document.getElementById('btnGuardarTexto');
            const btnNuevoPrograma = document.getElementById('btnNuevoPrograma');
            const btnAgregarPromocion = document.getElementById('btnAgregarPromocion');
            const contenedorPromociones = document.getElementById('contenedorPromociones');
            const modalTitle = document.getElementById('modalProgramaTitle');

            let programaIdAEliminar = null;
            let promocionesAEliminar = [];

            const API_URL = './api';

            const toggleModal = (modal, show = true) => {
                if (show) modal.classList.remove('hidden');
                else modal.classList.add('hidden');
            };

            document.querySelectorAll('.btnCerrarModal').forEach(b => b.addEventListener('click', () => toggleModal(modalEl, false)));
            document.querySelectorAll('.btnCerrarEliminar').forEach(b => b.addEventListener('click', () => toggleModal(modalEliminarEl, false)));

            const fetchJSON = async (url, options = {}) => {
                const res = await fetch(url, options);
                const data = await res.json().catch(() => ({ success: false, message: 'Respuesta del servidor no válida.' }));
                if (!res.ok && data.success !== false) {
                    data.success = false;
                }
                return data;
            };

            const agregarFilaPromocion = (promo = {}) => {
                const rowId = `promo_${Date.now()}_${Math.random().toString(36).substr(2, 4)}`;
                const itemDiv = document.createElement('div');
                itemDiv.className = 'grid grid-cols-12 gap-2 bg-slate-50 p-2.5 rounded-lg border border-slate-200 items-center promo-row';
                itemDiv.id = rowId;

                const id = promo.id || '';
                const nombre = promo.nombre_promocion || promo.codigo_promocion || promo.nombre || '';
                const inicio = promo.fecha_inicio || '';
                const fin = promo.fecha_fin || '';

                itemDiv.innerHTML = `
                    <input type="hidden" class="promo-id" value="${id}">
                    <div class="col-span-5">
                        <input type="text" required placeholder="Cohorte 2026-I" value="${nombre}" class="promo-nombre w-full border border-slate-300 rounded-md px-2.5 py-1.5 text-xs outline-none focus:ring-1 focus:ring-blue-500">
                    </div>
                    <div class="col-span-3">
                        <input type="date" required value="${inicio}" class="promo-inicio w-full border border-slate-300 rounded-md px-2 py-1.5 text-xs outline-none focus:ring-1 focus:ring-blue-500">
                    </div>
                    <div class="col-span-3">
                        <input type="date" required value="${fin}" class="promo-fin w-full border border-slate-300 rounded-md px-2 py-1.5 text-xs outline-none focus:ring-1 focus:ring-blue-500">
                    </div>
                    <div class="col-span-1 text-center">
                        <button type="button" class="btn-remove-promo text-slate-400 hover:text-red-600 font-bold text-lg leading-none transition">&times;</button>
                    </div>
                `;

                itemDiv.querySelector('.btn-remove-promo').addEventListener('click', () => {
                    if (id) {
                        promocionesAEliminar.push(parseInt(id));
                    }
                    itemDiv.remove();
                });

                contenedorPromociones.appendChild(itemDiv);
            };

            btnAgregarPromocion.addEventListener('click', () => agregarFilaPromocion());

            const cargarProgramas = async () => {
                const tbody = document.getElementById('tbodyProgramas');
                try {
                    const result = await fetchJSON(`${API_URL}/obtener_programas.php`);

                    if (result.success && Array.isArray(result.data) && result.data.length > 0) {
                        tbody.innerHTML = result.data.map(p => {
                            const instId = p.institucion_id ?? p.id_institucion ?? '';
                            return `
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-6 py-4 font-bold text-slate-400">#${p.id}</td>
                                    <td class="px-6 py-4 font-semibold text-slate-800">${p.nombre}</td>
                                    <td class="px-6 py-4">
                                        <span class="bg-blue-50 text-blue-800 text-xs font-medium px-2.5 py-1 rounded-full border border-blue-200">
                                            ${p.intensidad_horaria} Horas
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-slate-500">${p.institucion_nombre || 'N/A'}</td>
                                    <td class="px-6 py-4">
                                        ${(p.promociones && p.promociones.length > 0) 
                                            ? p.promociones.map(pr => `<span class="inline-block bg-slate-100 text-slate-700 text-[10px] font-semibold px-2 py-0.5 rounded mr-1 mb-1 border border-slate-200">${pr.nombre_promocion || pr.codigo_promocion || pr.nombre}</span>`).join('') 
                                            : '<span class="text-xs text-slate-400">Sin promociones</span>'}
                                    </td>
                                    <td class="px-6 py-4 text-right space-x-2">
                                        <button class="btn-editar font-medium text-blue-900 hover:text-blue-700 text-xs bg-blue-50 px-2.5 py-1.5 rounded-md border border-blue-200 transition" 
                                                data-id="${p.id}" 
                                                data-nombre="${p.nombre}" 
                                                data-horas="${p.intensidad_horaria}" 
                                                data-institucion="${instId}">
                                            Editar
                                        </button>
                                        <button class="btn-eliminar font-medium text-red-700 hover:text-red-800 text-xs bg-red-50 px-2.5 py-1.5 rounded-md border border-red-200 transition" 
                                                data-id="${p.id}" 
                                                data-nombre="${p.nombre}">
                                            Eliminar
                                        </button>
                                    </td>
                                </tr>
                            `;
                        }).join('');
                    } else {
                        tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">No hay programas registrados.</td></tr>`;
                    }
                } catch (e) {
                    console.error("Error al cargar programas:", e);
                    tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-8 text-center text-red-500">Error al consultar los programas.</td></tr>`;
                }
            };

            const cargarInstituciones = async () => {
                const selectInst = document.getElementById('institucion_id');
                try {
                    const result = await fetchJSON(`${API_URL}/obtener_instituciones.php`);

                    if (result.success && Array.isArray(result.data) && result.data.length > 0) {
                        selectInst.innerHTML = '<option value="">Seleccione una institución...</option>' +
                            result.data.map(i => `<option value="${i.id}">${i.nombre}</option>`).join('');
                    } else {
                        selectInst.innerHTML = '<option value="">No hay instituciones disponibles</option>';
                    }
                } catch (e) {
                    selectInst.innerHTML = '<option value="">Error al cargar instituciones</option>';
                }
            };

            btnNuevoPrograma.addEventListener('click', async () => {
                await cargarInstituciones();
                form.reset();
                promocionesAEliminar = [];
                document.getElementById('programa_id').value = '';
                document.getElementById('formAlert').innerHTML = '';
                contenedorPromociones.innerHTML = '';
                modalTitle.textContent = 'Crear Programa Académico';
                btnGuardarTexto.textContent = 'Guardar Programa';
                
                agregarFilaPromocion();
                toggleModal(modalEl, true);
            });

            // Delegación de eventos directamente usando data-attributes del DOM
            document.getElementById('tbodyProgramas').addEventListener('click', async (e) => {
                const btnEditar = e.target.closest('.btn-editar');
                const btnEliminar = e.target.closest('.btn-eliminar');

                if (btnEditar) {
                    const id = btnEditar.getAttribute('data-id');
                    const nombre = btnEditar.getAttribute('data-nombre');
                    const horas = btnEditar.getAttribute('data-horas');
                    const instId = btnEditar.getAttribute('data-institucion');

                    // Asegurar que las opciones de instituciones existan en el DOM
                    await cargarInstituciones();

                    promocionesAEliminar = [];
                    document.getElementById('formAlert').innerHTML = '';
                    document.getElementById('programa_id').value = id;
                    document.getElementById('institucion_id').value = String(instId);
                    document.getElementById('nombre').value = nombre;
                    document.getElementById('intensidad_horaria').value = horas;

                    contenedorPromociones.innerHTML = '';

                    // Consultar únicamente las promociones pertenecientes a este programa
                    try {
                        const result = await fetchJSON(`${API_URL}/obtener_promociones.php?programa_id=${id}`);
                        if (result.success && Array.isArray(result.data) && result.data.length > 0) {
                            result.data.forEach(p => agregarFilaPromocion(p));
                        } else {
                            agregarFilaPromocion();
                        }
                    } catch (err) {
                        console.error("Error al obtener promociones:", err);
                        agregarFilaPromocion();
                    }

                    modalTitle.textContent = 'Editar Programa Académico';
                    btnGuardarTexto.textContent = 'Actualizar Programa';
                    toggleModal(modalEl, true);
                }

                if (btnEliminar) {
                    programaIdAEliminar = parseInt(btnEliminar.getAttribute('data-id'));
                    document.getElementById('nombreProgramaEliminar').textContent = btnEliminar.getAttribute('data-nombre');
                    toggleModal(modalEliminarEl, true);
                }
            });

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formAlert = document.getElementById('formAlert');
                formAlert.innerHTML = '';

                const id = document.getElementById('programa_id').value;
                const isEdit = id !== '';

                const payloadPrograma = {
                    institucion_id: parseInt(document.getElementById('institucion_id').value) || 0,
                    nombre: document.getElementById('nombre').value.trim(),
                    intensidad_horaria: parseInt(document.getElementById('intensidad_horaria').value) || 0
                };

                if (isEdit) {
                    payloadPrograma.id = parseInt(id);
                }

                btnGuardar.disabled = true;

                try {
                    const endpointProg = isEdit ? `${API_URL}/editar_programa.php` : `${API_URL}/crear_programa.php`;
                    const resultProg = await fetchJSON(endpointProg, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payloadPrograma)
                    });

                    if (!resultProg.success) {
                        throw new Error(resultProg.message || 'Error al guardar el programa.');
                    }

                    const programaIdFinal = isEdit ? parseInt(id) : resultProg.data.id;
                    const peticionesPromociones = [];

                    if (isEdit && promocionesAEliminar.length > 0) {
                        promocionesAEliminar.forEach(promoId => {
                            peticionesPromociones.push(
                                fetchJSON(`${API_URL}/eliminar_promocion.php`, {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json' },
                                    body: JSON.stringify({ id: promoId })
                                })
                            );
                        });
                    }

                    document.querySelectorAll('.promo-row').forEach(row => {
                        const promoId = row.querySelector('.promo-id').value;
                        const nombre = row.querySelector('.promo-nombre').value.trim();
                        const inicio = row.querySelector('.promo-inicio').value;
                        const fin = row.querySelector('.promo-fin').value;

                        if (nombre && inicio && fin) {
                            const payloadPromo = {
                                programa_id: programaIdFinal,
                                nombre_promocion: nombre,
                                fecha_inicio: inicio,
                                fecha_fin: fin
                            };

                            if (promoId) {
                                payloadPromo.id = parseInt(promoId);
                                peticionesPromociones.push(
                                    fetchJSON(`${API_URL}/editar_promocion.php`, {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/json' },
                                        body: JSON.stringify(payloadPromo)
                                    })
                                );
                            } else {
                                peticionesPromociones.push(
                                    fetchJSON(`${API_URL}/crear_promocion.php`, {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/json' },
                                        body: JSON.stringify(payloadPromo)
                                    })
                                );
                            }
                        }
                    });

                    if (peticionesPromociones.length > 0) {
                        const resultadosPromos = await Promise.all(peticionesPromociones);
                        const errorPromo = resultadosPromos.find(r => !r.success);
                        if (errorPromo) {
                            throw new Error(`Se guardó el programa pero hubo un problema con las promociones: ${errorPromo.message}`);
                        }
                    }

                    toggleModal(modalEl, false);
                    form.reset();
                    mostrarAlertaGlobal('bg-green-100 text-green-800 border-green-200', 'Programa y promociones guardados correctamente.');
                    cargarProgramas();

                } catch (error) {
                    formAlert.innerHTML = `<div class="p-3 bg-red-50 text-red-700 border border-red-200 rounded-lg text-xs">${error.message}</div>`;
                } finally {
                    btnGuardar.disabled = false;
                }
            });

            document.getElementById('btnConfirmarEliminar').addEventListener('click', async () => {
                if (!programaIdAEliminar) return;

                try {
                    const result = await fetchJSON(`${API_URL}/eliminar_programa.php`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: programaIdAEliminar })
                    });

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

            // Carga inicial
            await cargarInstituciones();
            await cargarProgramas();
        });
    </script>
</body>

</html>
