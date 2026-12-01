<?php
require_once 'session_check.php';
verificarRol(2); // Exclusivo para Operador / Generador
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGROCOSTOS - Panel Operativo</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Iconos Lucide -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Tipografía Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
        }
        .card-shadow {
            box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.04);
        }
    </style>
</head>

<body class="text-slate-700 min-h-screen flex flex-col justify-between">

    <div>
        <!-- BARRA SUPERIOR VERDE INSTITUCIONAL -->
        <header class="bg-emerald-600 text-white shadow-sm sticky top-0 z-30">
            <div class="w-full px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
                
                <!-- Logotipo y Título -->
                <div class="flex items-center gap-3">
                    <img src="assets/LogoAgrocostos.png" 
                         alt="Logo AGROCOSTOS" 
                         class="w-10 h-10 rounded-xl object-cover shadow-sm">
                    <div>
                        <span class="font-bold text-base sm:text-lg tracking-wide block leading-tight">AGROCOSTOS</span>
                        <span class="text-[11px] text-emerald-50 block">Sistema Agrícola de Gestión Financiera • TecNM Cd. Guzmán</span>
                    </div>
                </div>

                <!-- Insignia de Rol y Botón Cerrar Sesión -->
                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-1.5 bg-emerald-700/80 border border-emerald-500/50 text-white text-xs font-medium px-3.5 py-1.5 rounded-full">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-200"></i>
                        <span>Operador / Generador</span>
                    </div>

                    <a href="logout.php" class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg shadow-sm transition-colors">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                        <span>Cerrar Sesión</span>
                    </a>
                </div>

            </div>
        </header>

        <!-- CONTENEDOR PRINCIPAL -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 py-7">
            
            <!-- TARJETA DE BIENVENIDA Y TÍTULO DE SECCIÓN -->
            <div class="bg-white rounded-2xl border border-slate-200 card-shadow p-6 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="clipboard-list" class="w-5 h-5 text-emerald-600"></i>
                        <h1 class="text-lg sm:text-xl font-bold text-slate-800 tracking-tight">
                            Panel Operativo de Captura Agrícola
                        </h1>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Bienvenido, <strong class="text-slate-700"><?php echo htmlspecialchars($_SESSION['nombre_completo'] ?? 'Operador'); ?></strong>. Registro de aplicaciones de insumos, jornales, costos indirectos y control de parcelas.
                    </p>
                </div>

                <div class="flex items-center gap-2 text-xs text-slate-500 bg-slate-50 px-3.5 py-2 rounded-xl border border-slate-200/80">
                    <i data-lucide="database" class="w-4 h-4 text-emerald-600"></i>
                    <span>BD: <strong class="text-slate-700">agrocostos_db</strong></span>
                </div>
            </div>

            <!-- CUADRÍCULA DE MÓDULOS OPERATIVOS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                
                <!-- Tarjeta 1: Registro de Costos -->
                <div class="bg-white rounded-2xl border border-slate-200 card-shadow p-6 flex flex-col justify-between hover:border-emerald-500/50 transition-all">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Operación</span>
                            <i data-lucide="file-plus-2" class="w-4 h-4 text-emerald-600"></i>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-1.5">Registro de Costos</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Captura de aplicaciones de insumos, labores y costos indirectos por parcela.
                        </p>
                    </div>
                    <div class="pt-5 mt-5 border-t border-slate-100">
                         <a href="registroCostos.php" class="w-full inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-semibold rounded-lg transition-colors">
                            <span>Capturar Costos</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>

                <!-- Tarjeta 2: Parcelas y Cultivos -->
                <div class="bg-white rounded-2xl border border-slate-200 card-shadow p-6 flex flex-col justify-between hover:border-emerald-500/50 transition-all">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Superficie</span>
                            <i data-lucide="sprout" class="w-4 h-4 text-emerald-600"></i>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-1.5">Parcelas y Cultivos</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Alta y consulta de parcelas, superficie en hectáreas y ciclos asignados.
                        </p>
                    </div>
                    <div class="pt-5 mt-5 border-t border-slate-100">
                        <a href="#" class="w-full inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-semibold rounded-lg transition-colors">
                            <span>Gestionar Parcelas</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>

                <!-- Tarjeta 3: Catálogo de Insumos -->
                <div class="bg-white rounded-2xl border border-slate-200 card-shadow p-6 flex flex-col justify-between hover:border-emerald-500/50 transition-all">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Inventario</span>
                            <i data-lucide="package" class="w-4 h-4 text-emerald-600"></i>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-1.5">Catálogo de Insumos</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Administración de fertilizantes, semillas, agroquímicos y costos unitarios.
                        </p>
                    </div>
                    <div class="pt-5 mt-5 border-t border-slate-100">
                        <a href="#" class="w-full inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-semibold rounded-lg transition-colors">
                            <span>Ver Insumos</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>

                <!-- Tarjeta 4: Bitácora de Jornales -->
                <div class="bg-white rounded-2xl border border-slate-200 card-shadow p-6 flex flex-col justify-between hover:border-emerald-500/50 transition-all">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Mano de Obra</span>
                            <i data-lucide="clock" class="w-4 h-4 text-emerald-600"></i>
                        </div>
                        <h3 class="text-base font-bold text-slate-800 mb-1.5">Bitácora de Jornales</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Registro de tareas agrícolas realizadas, horas trabajadas y tarifas por hora.
                        </p>
                    </div>
                    <div class="pt-5 mt-5 border-t border-slate-100">
                        <a href="#" class="w-full inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-semibold rounded-lg transition-colors">
                            <span>Registrar Jornales</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <!-- PIE DE PÁGINA INSTITUCIONAL -->
    <footer class="max-w-7xl w-full mx-auto px-4 sm:px-6 py-4 border-t border-slate-200/80 flex items-center justify-between text-[11px] text-slate-400">
        <span class="flex items-center gap-1">
            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-600"></i>
            Acceso seguro RBAC • Nivel 2 (Operador)
        </span>
        <span>TecNM Cd. Guzmán • 2026</span>
    </footer>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
</body>
</html>