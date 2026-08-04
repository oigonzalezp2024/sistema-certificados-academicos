<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Firmantes Autorizados por Promoción</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen text-slate-800 p-4 md:p-8">

    <div class="max-w-6xl mx-auto space-y-6">
        
        <!-- Header -->
        <header class="flex flex-col md:flex-row md:items-center md:justify-between bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Firmantes Autorizados por Promoción</h1>
                <p class="text-xs text-slate-500 mt-1">Asignación y jerarquía de orden de firmas en los certificados expedidos</p>
            </div>
            <div class="mt-4 md:mt-0">
                <a href="./" class="inline-flex items-center text-xs font-semibold text-blue-900 hover:text-blue-700">
                    &larr; Volver al Panel Principal
                </a>
            </div>
        </header>

        <!-- Alertas Globales -->
        <div id="globalAlert"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            <!-- Panel Izquierdo: Formulario y Selección -->
            <div class="lg:col-span-5 space-y-4">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider border-b border-slate-100 pb-2">
                        1. Seleccionar Programa y Cohorte
                    </h2>

                    <div class="space-y-3 text-xs">
                        <div>
                            <label for="selectInstitucion" class="block font-semibold text-slate-700 mb-1">
                                INSTITUCIÓN <span class="text-red-500">*</span>
                            </label>
                            <select id="selectInstitucion" class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-blue-900 bg-white">
                                <option value="">Cargando instituciones...</option>
                            </select>
                        </div>

                        <div>
                            <label for="selectPrograma" class="block font-semibold text-slate-700 mb-1">
                                PROGRAMA ACADÉMICO <span class="text-red-500">*</span>
                            </label>
                            <select id="selectPrograma" disabled class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-blue-900 bg-white disabled:bg-slate-50 disabled:text-slate-400">
                                <option value="">Seleccione una institución primero...</option>
                            </select>
                        </div>

                        <div>
                            <label for="selectPromocion" class="block font-semibold text-slate-700 mb-1">
                                PROMOCIÓN / COHORTE <span class="text-red-500">*</span>
                            </label>
                            <select id="selectPromocion" disabled class="w-full border border-slate-300 rounded-lg p-2.5 outline-none focus:ring-2 focus:ring-blue-900 bg-white disabled:bg-slate-50 disabled:text-slate-400">
                                <option value="">Seleccione un programa primero...</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Panel Dinámico de Firmantes -->
                <div id="panelFirmantes" class="hidden bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">
                            2. Jerarquía de Firmas
                        </h2>
                        <button type="button" id="btnAgregarFirmante" class="text-xs bg-blue-50 text-blue-900 hover:bg-blue-100 border border-blue-200 font-bold px-2.5 py-1 rounded-md transition">
                            + Agregar Firma
                        </button>
                    </div>

                    <form id="formFirmantes" class="space-y-4">
                        <div class="grid grid-cols-12 gap-2 text-[11px] font-bold text-slate-400 uppercase tracking-wider px-1">
                            <div class="col-span-2 text-center">Orden</div>
                            <div class="col-span-9">Autoridad / Cargo</div>
                            <div class="col-span-1"></div>
                        </div>

                        <div id="contenedorFirmantes" class="space-y-2">
                            <!-- Filas dinámicas generadas mediante JS -->
                        </div>

                        <button type="submit" class="w-full bg-blue-900 hover:bg-blue-800 text-white font-bold py-2.5 px-4 rounded-lg text-xs transition shadow-sm">
                            Guardar Jerarquía de Firmas
                        </button>
                    </form>
                </div>
            </div>

            <!-- Panel Derecho: Tabla Resumen Paginada (15 por página) -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h3 class="text-base font-bold text-slate-800">Resumen de Asignaciones de Firmas</h3>
                            <p class="text-xs text-slate-500">Histórico de autoridades configuradas por programa y cohorte (15 por página)</p>
                        </div>
                        <button id="btnRefrescarTabla" class="text-xs text-blue-900 hover:underline font-semibold flex items-center gap-1">
                            <span>&#8634;</span> Actualizar
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase tracking-wider">
                                    <th class="p-3">Programa Académico</th>
                                    <th class="p-3">Promoción / Cohorte</th>
                                    <th class="p-3">Firmantes Autorizados (Orden)</th>
                                    <th class="p-3 text-center">Período Promoción</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyRelaciones" class="divide-y divide-slate-100 text-slate-700">
                                <tr>
                                    <td colspan="4" class="p-4 text-center text-slate-400">Cargando asignaciones...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    <div id="contenedorPaginacion" class="flex flex-col sm:flex-row items-center justify-between pt-3 border-t border-slate-100 text-xs text-slate-500 gap-3">
                        <span id="infoPaginacion">Mostrando 0 registros</span>
                        <div class="flex items-center space-x-1" id="botonesPaginacion">
                            <!-- Botones numéricos dinámicos -->
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Script JS del Módulo -->
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const selectInst = document.getElementById('selectInstitucion');
            const selectProg = document.getElementById('selectPrograma');
            const selectPromo = document.getElementById('selectPromocion');
            const panelFirmantes = document.getElementById('panelFirmantes');
            const contenedorFirmantes = document.getElementById('contenedorFirmantes');
            const formFirmantes = document.getElementById('formFirmantes');
            const btnAgregarFirmante = document.getElementById('btnAgregarFirmante');

            const tbodyRelaciones = document.getElementById('tbodyRelaciones');
            const btnRefrescarTabla = document.getElementById('btnRefrescarTabla');
            const infoPaginacion = document.getElementById('infoPaginacion');
            const botonesPaginacion = document.getElementById('botonesPaginacion');

            const API_URL = './api';
            let autoridadesDisponibles = [];
            let paginaActual = 1;

            const fetchJSON = async (url, options = {}) => {
                try {
                    const res = await fetch(url, options);
                    const data = await res.json().catch(() => ({ success: false, message: 'Respuesta no válida del servidor.' }));
                    if (!res.ok && data.success !== false) data.success = false;
                    return data;
                } catch (err) {
                    return { success: false, message: 'Error de conexión con la API backend.' };
                }
            };

            const mostrarAlertaGlobal = (clasesColor, mensaje) => {
                const alertBox = document.getElementById('globalAlert');
                if (!alertBox) return;
                
                alertBox.innerHTML = `
                    <div class="p-4 rounded-xl border text-sm font-medium flex justify-between items-center shadow-sm ${clasesColor}">
                        <span>${mensaje}</span>
                        <button onclick="this.parentElement.remove()" class="text-xs font-bold px-2 py-1 hover:opacity-75">&times;</button>
                    </div>
                `;
            };

            // 1. Renderizar Botones de Paginación (15 en 15)
            const renderizarPaginacion = (pagination) => {
                if (!infoPaginacion || !botonesPaginacion) return;

                const { page, total_pages, total_records, per_page } = pagination;
                paginaActual = page;

                const inicio = total_records === 0 ? 0 : (page - 1) * per_page + 1;
                const fin = Math.min(page * per_page, total_records);

                infoPaginacion.textContent = `Mostrando ${inicio} a ${fin} de ${total_records} registros`;
                botonesPaginacion.innerHTML = '';

                if (total_pages <= 1) return;

                const btnPrev = document.createElement('button');
                btnPrev.className = `px-2.5 py-1 rounded border text-xs font-medium transition ${page > 1 ? 'bg-white hover:bg-slate-100 text-slate-700 border-slate-300' : 'bg-slate-50 text-slate-300 border-slate-200 cursor-not-allowed'}`;
                btnPrev.textContent = 'Anterior';
                btnPrev.disabled = page <= 1;
                btnPrev.onclick = () => cambiarPagina(page - 1);
                botonesPaginacion.appendChild(btnPrev);

                for (let i = 1; i <= total_pages; i++) {
                    const btnNum = document.createElement('button');
                    btnNum.className = `px-2.5 py-1 rounded text-xs font-bold border transition ${i === page ? 'bg-blue-900 text-white border-blue-900' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-100'}`;
                    btnNum.textContent = i;
                    btnNum.onclick = () => cambiarPagina(i);
                    botonesPaginacion.appendChild(btnNum);
                }

                const btnNext = document.createElement('button');
                btnNext.className = `px-2.5 py-1 rounded border text-xs font-medium transition ${page < total_pages ? 'bg-white hover:bg-slate-100 text-slate-700 border-slate-300' : 'bg-slate-50 text-slate-300 border-slate-200 cursor-not-allowed'}`;
                btnNext.textContent = 'Siguiente';
                btnNext.disabled = page >= total_pages;
                btnNext.onclick = () => cambiarPagina(page + 1);
                botonesPaginacion.appendChild(btnNext);
            };

            const cambiarPagina = async (nuevaPagina) => {
                paginaActual = nuevaPagina;
                await cargarTablaRelaciones(paginaActual);
            };

            // 2. Cargar Tabla de Resumen
            const cargarTablaRelaciones = async (page = 1) => {
                if (!tbodyRelaciones) return;

                tbodyRelaciones.innerHTML = '<tr><td colspan="4" class="p-4 text-center text-slate-400">Cargando asignaciones...</td></tr>';
                
                const res = await fetchJSON(`${API_URL}/obtener_relaciones_firmantes.php?page=${page}`);
                
                if (!res.success || !Array.isArray(res.data) || res.data.length === 0) {
                    tbodyRelaciones.innerHTML = '<tr><td colspan="4" class="p-4 text-center text-slate-400">No hay configuraciones de firmas registradas aún.</td></tr>';
                    renderizarPaginacion({ page: 1, total_pages: 1, total_records: 0, per_page: 15 });
                    return;
                }

                tbodyRelaciones.innerHTML = res.data.map(item => {
                    const firmantesList = item.firmantes.map(f => `
                        <div class="flex items-center space-x-1.5 my-0.5">
                            <span class="bg-blue-100 text-blue-900 font-bold px-1.5 py-0.5 rounded text-[10px]">#${f.orden}</span>
                            <span class="font-medium text-slate-800">${f.nombre}</span>
                            <span class="text-slate-400 text-[11px]">(${f.cargo})</span>
                        </div>
                    `).join('');

                    const fInicio = item.fecha_inicio 
                        ? new Date(item.fecha_inicio + 'T00:00:00').toLocaleDateString('es-CO', { year: 'numeric', month: 'short' }) 
                        : '';
                    const fFin = item.fecha_fin 
                        ? new Date(item.fecha_fin + 'T00:00:00').toLocaleDateString('es-CO', { year: 'numeric', month: 'short' }) 
                        : '';
                    
                    const periodoTexto = (fInicio && fFin) 
                        ? `${fInicio} — ${fFin}` 
                        : '<span class="text-slate-400 italic">No definida</span>';

                    return `
                        <tr class="hover:bg-slate-50 transition">
                            <td class="p-3 font-semibold text-slate-800 align-top">${item.programa_nombre}</td>
                            <td class="p-3 font-medium text-blue-900 align-top">${item.promocion_nombre}</td>
                            <td class="p-3 align-top">${firmantesList}</td>
                            <td class="p-3 text-center align-top whitespace-nowrap text-slate-500 capitalize">${periodoTexto}</td>
                        </tr>
                    `;
                }).join('');

                renderizarPaginacion(res.pagination);
            };

            // 3. Selección en Cascada
            const cargarInstituciones = async () => {
                const res = await fetchJSON(`${API_URL}/obtener_instituciones.php`);
                if (res.success && Array.isArray(res.data)) {
                    selectInst.innerHTML = '<option value="">Seleccione una institución...</option>' +
                        res.data.map(i => `<option value="${i.id}">${i.nombre}</option>`).join('');
                }
            };

            selectInst.addEventListener('change', async () => {
                const instId = selectInst.value;
                panelFirmantes.classList.add('hidden');
                selectPromo.disabled = true;
                selectPromo.innerHTML = '<option value="">Seleccione un programa...</option>';

                if (!instId) {
                    selectProg.disabled = true;
                    selectProg.innerHTML = '<option value="">Seleccione una institución...</option>';
                    return;
                }

                const resAut = await fetchJSON(`${API_URL}/obtener_autoridades.php?institucion_id=${instId}`);
                autoridadesDisponibles = (resAut.success && Array.isArray(resAut.data)) ? resAut.data : [];

                const resProg = await fetchJSON(`${API_URL}/obtener_programas.php`);
                if (resProg.success && Array.isArray(resProg.data)) {
                    const filtrados = resProg.data.filter(p => (p.institucion_id ?? p.id_institucion) == instId);
                    selectProg.disabled = false;
                    selectProg.innerHTML = '<option value="">Seleccione un programa...</option>' +
                        filtrados.map(p => `<option value="${p.id}">${p.nombre}</option>`).join('');
                }
            });

            selectProg.addEventListener('change', async () => {
                const progId = selectProg.value;
                panelFirmantes.classList.add('hidden');

                if (!progId) {
                    selectPromo.disabled = true;
                    selectPromo.innerHTML = '<option value="">Seleccione un programa...</option>';
                    return;
                }

                const resPromo = await fetchJSON(`${API_URL}/obtener_promociones.php?programa_id=${progId}`);
                if (resPromo.success && Array.isArray(resPromo.data) && resPromo.data.length > 0) {
                    selectPromo.disabled = false;
                    selectPromo.innerHTML = '<option value="">Seleccione una promoción...</option>' +
                        resPromo.data.map(pr => `<option value="${pr.id}">${pr.nombre_promocion || pr.nombre}</option>`).join('');
                } else {
                    selectPromo.disabled = true;
                    selectPromo.innerHTML = '<option value="">No hay promociones registradas</option>';
                }
            });

            // 4. Filas Dinámicas
            const reordenarFilas = () => {
                const filas = contenedorFirmantes.querySelectorAll('.firmante-row');
                filas.forEach((row, idx) => {
                    row.querySelector('.firmante-orden').value = idx + 1;
                });
            };

            const agregarFilaFirmante = (firmante = {}) => {
                const rowDiv = document.createElement('div');
                rowDiv.className = 'grid grid-cols-12 gap-2 bg-slate-50 p-2.5 rounded-lg border border-slate-200 items-center firmante-row';

                const autoridadId = firmante.autoridad_id || '';
                const orden = firmante.orden_firma || (contenedorFirmantes.children.length + 1);

                const opcionesAutoridades = autoridadesDisponibles.map(a => `
                    <option value="${a.id}" ${a.id == autoridadId ? 'selected' : ''}>
                        ${a.nombre} — ${a.cargo}
                    </option>
                `).join('');

                rowDiv.innerHTML = `
                    <div class="col-span-2">
                        <input type="number" min="1" required value="${orden}" class="firmante-orden w-full border border-slate-300 rounded-md px-2 py-1.5 text-xs outline-none focus:ring-1 focus:ring-blue-500 text-center font-bold">
                    </div>
                    <div class="col-span-9">
                        <select required class="firmante-autoridad w-full border border-slate-300 rounded-md px-2 py-1.5 text-xs outline-none focus:ring-1 focus:ring-blue-500 bg-white">
                            <option value="">Seleccione autoridad...</option>
                            ${opcionesAutoridades}
                        </select>
                    </div>
                    <div class="col-span-1 text-center">
                        <button type="button" class="btn-remove-firmante text-slate-400 hover:text-red-600 font-bold text-lg leading-none transition">&times;</button>
                    </div>
                `;

                rowDiv.querySelector('.btn-remove-firmante').addEventListener('click', () => {
                    rowDiv.remove();
                    reordenarFilas();
                });

                contenedorFirmantes.appendChild(rowDiv);
            };

            selectPromo.addEventListener('change', async () => {
                const promoId = selectPromo.value;
                if (!promoId) {
                    panelFirmantes.classList.add('hidden');
                    return;
                }

                contenedorFirmantes.innerHTML = '';
                const res = await fetchJSON(`${API_URL}/obtener_firmantes_promocion.php?promocion_id=${promoId}`);

                if (res.success && Array.isArray(res.data) && res.data.length > 0) {
                    res.data.forEach(f => agregarFilaFirmante(f));
                } else {
                    agregarFilaFirmante();
                }

                panelFirmantes.classList.remove('hidden');
            });

            btnAgregarFirmante.addEventListener('click', () => agregarFilaFirmante());

            // 5. Submit Formulario
            formFirmantes.addEventListener('submit', async (e) => {
                e.preventDefault();
                const promoId = parseInt(selectPromo.value);
                if (!promoId) return;

                const firmantes = [];
                let errorDuplicados = false;
                const autoridadesSeleccionadas = new Set();
                const ordenesSeleccionados = new Set();

                document.querySelectorAll('.firmante-row').forEach(row => {
                    const autId = parseInt(row.querySelector('.firmante-autoridad').value);
                    const ord = parseInt(row.querySelector('.firmante-orden').value);

                    if (autoridadesSeleccionadas.has(autId) || ordenesSeleccionados.has(ord)) {
                        errorDuplicados = true;
                    }

                    autoridadesSeleccionadas.add(autId);
                    ordenesSeleccionados.add(ord);

                    if (autId && ord) {
                        firmantes.push({ autoridad_id: autId, orden_firma: ord });
                    }
                });

                if (errorDuplicados) {
                    mostrarAlertaGlobal('bg-red-100 text-red-800 border-red-200', 'Error: No puede repetir autoridades ni posiciones de orden en la misma cohorte.');
                    return;
                }

                const payload = { promocion_id: promoId, firmantes: firmantes };

                const res = await fetchJSON(`${API_URL}/guardar_firmantes_promocion.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                if (res.success) {
                    mostrarAlertaGlobal('bg-green-100 text-green-800 border-green-200', 'Firmantes asignados correctamente a la promoción.');
                    await cargarTablaRelaciones(paginaActual);
                } else {
                    mostrarAlertaGlobal('bg-red-100 text-red-800 border-red-200', res.message || 'Error al guardar firmantes.');
                }
            });

            if (btnRefrescarTabla) {
                btnRefrescarTabla.addEventListener('click', () => cargarTablaRelaciones(paginaActual));
            }

            // Inicio
            await cargarInstituciones();
            await cargarTablaRelaciones(1);
        });
    </script>
</body>
</html>
