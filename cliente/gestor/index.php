<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión y Verificación de Certificados</title>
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
                <a href="index.php" class="hover:text-blue-200 transition">Inicio</a>
                <a href="programas.php" class="hover:text-blue-200 transition">Gestionar Programas</a>
                <a href="../certificados/index.php" class="hover:text-blue-200 transition">Tabla de Certificados</a>
                <a href="crear.php" class="hover:text-blue-200 transition">Emitir Nuevo</a>
                <a href="buscar.php" class="hover:text-blue-200 transition">Buscar por Cédula</a>
            </nav>
        </div>
    </header>

    <!-- Contenido Principal / Dashboard -->
    <main class="max-w-6xl mx-auto px-6 py-10 flex-1 w-full space-y-10">

        <!-- Banner de Bienvenida -->
        <div class="bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 rounded-2xl p-8 text-white shadow-xl relative overflow-hidden">
            <div class="relative z-10 max-w-2xl space-y-3">
                <span class="bg-blue-800 text-blue-200 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">
                    Módulo de Gestión
                </span>
                <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl">
                    Emisión y Verificación Instantánea de Certificados
                </h2>
                <p class="text-slate-300 text-sm leading-relaxed">
                    Gestione la expedición de diplomados y certificaciones académicas con firma digitalizada y validación mediante código único e historial estructurado.
                </p>
            </div>
        </div>

        <!-- Accesos Rápidos (Módulos) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Card 1: Programas Académicos -->
            <a href="programas.php" class="group bg-white rounded-xl p-6 shadow-sm border border-slate-200 hover:shadow-md hover:border-blue-500 transition duration-200 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-lg bg-indigo-50 text-indigo-900 flex items-center justify-center font-bold text-xl group-hover:bg-indigo-900 group-hover:text-white transition">
                        📚
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 group-hover:text-blue-900 transition">
                        Gestionar Programas
                    </h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Administre la oferta académica de la institución, cree diplomados, cursos o talleres y defina su intensidad horaria.
                    </p>
                </div>
                <div class="flex items-center text-sm font-bold text-blue-900 group-hover:translate-x-1 transition duration-200">
                    <span>Configurar programas</span>
                    <span class="ml-2">&rarr;</span>
                </div>
            </a>
            <!-- Card 1: Autoridades Académicas -->
            <a href="../autoridades/index.php" class="group bg-white rounded-xl p-6 shadow-sm border border-slate-200 hover:shadow-md hover:border-blue-500 transition duration-200 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-lg bg-indigo-50 text-indigo-900 flex items-center justify-center font-bold text-xl group-hover:bg-indigo-900 group-hover:text-white transition">
                        📚
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 group-hover:text-blue-900 transition">
                        Gestionar Autoridades
                    </h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Administre las autoridades Académicas.
                    </p>
                </div>
                <div class="flex items-center text-sm font-bold text-blue-900 group-hover:translate-x-1 transition duration-200">
                    <span>Configurar programas</span>
                    <span class="ml-2">&rarr;</span>
                </div>
            </a>

            <!-- Card 2: Emisión -->
            <a href="crear.php" class="group bg-white rounded-xl p-6 shadow-sm border border-slate-200 hover:shadow-md hover:border-blue-500 transition duration-200 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-lg bg-blue-50 text-blue-900 flex items-center justify-center font-bold text-xl group-hover:bg-blue-900 group-hover:text-white transition">
                        +
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 group-hover:text-blue-900 transition">
                        Emitir Certificado
                    </h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Registre los datos de un estudiante, asocie su programa académico y genere el documento PDF firmado de forma automatizada.
                    </p>
                </div>
                <div class="flex items-center text-sm font-bold text-blue-900 group-hover:translate-x-1 transition duration-200">
                    <span>Acceder al formulario</span>
                    <span class="ml-2">&rarr;</span>
                </div>
            </a>

            <!-- Card 3: Búsqueda -->
            <a href="buscar.php" class="group bg-white rounded-xl p-6 shadow-sm border border-slate-200 hover:shadow-md hover:border-blue-500 transition duration-200 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="w-12 h-12 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xl group-hover:bg-slate-800 group-hover:text-white transition">
                        🔍
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 group-hover:text-blue-900 transition">
                        Consultar Estudiante
                    </h3>
                    <p class="text-sm text-slate-500 leading-relaxed">
                        Busque certificados vigentes mediante la cédula o número de documento de identidad del estudiante para visualizar o descargar copias.
                    </p>
                </div>
                <div class="flex items-center text-sm font-bold text-blue-900 group-hover:translate-x-1 transition duration-200">
                    <span>Ir a la consulta</span>
                    <span class="ml-2">&rarr;</span>
                </div>
            </a>

        </div>

        <!-- Barra de Validación Directa por Código Único -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
            <div>
                <h3 class="font-bold text-slate-800 text-base">Validación Directa de Documento</h3>
                <p class="text-xs text-slate-500">Ingrese el código de verificación (Ej: CERT-2026-XXXXXX) impreso al pie del certificado PDF.</p>
            </div>

            <form id="formValidarDirecto" class="flex gap-3">
                <input type="text" id="codigoDirecto" required placeholder="Ej: CERT-2026-88942-X" class="flex-1 border border-slate-300 rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none uppercase font-mono">
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-medium px-6 py-2.5 rounded-lg text-sm transition shadow">
                    Verificar PDF
                </button>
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
        document.getElementById('formValidarDirecto').addEventListener('submit', (e) => {
            e.preventDefault();
            const codigo = document.getElementById('codigoDirecto').value.trim();
            if (codigo) {
                window.open(`ver_pdf.php?code=${encodeURIComponent(codigo)}`, '_blank');
            }
        });
    </script>
</body>

</html>
