<?php
// ============================================================================
// SISTEMA AGROCOSTOS - Módulo de Registro de Costos (Año 1)
// Conexión con el proyecto final y control de sesión
// ============================================================================
session_start();
require_once 'conexion_db.php';

// Permitir acceso únicamente a Administrador (1) y Operador (2)
if (!isset($_SESSION['id_rol']) || !in_array((int)$_SESSION['id_rol'], [1, 2])) {
    header("Location: index.php?error=no_session");
    exit();
}

// Definir el menú principal correspondiente según el rol activo
$ruta_menu_principal = ((int)$_SESSION['id_rol'] === 1) ? 'dashboard_admin.php' : 'dashboard_usuario.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGROCOSTOS - Registro de Costos Año 1</title>
    <!-- Tailwind CSS desde CDN para diseño moderno y responsivo -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Iconos Lucide desde CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- html2pdf.js para exportación directa a PDF en el navegador -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <!-- Fuentes Google: Inter para tipografía corporativa y limpia -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Importamos Font Awesome icons para los iconos como flecha de Botón de volver al menu Principal -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f6f9;
        }
        /* Ocultar flechas en inputs de número para mejor estética */
        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button { 
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
        }
        /* Sombras suaves personalizadas */
        .card-shadow {
            box-shadow: 0 4px 18px 0 rgba(0, 0, 0, 0.04);
        }
    </style>
</head>

<body class="text-slate-700 min-h-screen flex flex-col">

    <!-- HEADER / BARRA DE NAVEGACIÓN PRINCIPAL -->
    <header class="bg-emerald-600 text-white shadow-md border-b border-emerald-900 sticky top-0 z-30">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            
            <div class="flex items-center space-x-3 cursor-pointer" onclick="irAlMenuPrincipal()">
                
                <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center text-white shadow-lg">
                    <img src="assets/LogoAgrocostosSL.png" alt="Logo Agrocostos" class="w-full h-full object-contain">
                </div>
                
                <div>
                    <h1 class="font-bold text-lg leading-tight tracking-wide">AGROCOSTOS</h1>
                    <p class="text-xs text-emerald-200">Sistema Agrícola de Gestión Financiera</p>
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-700 text-emerald-100 border border-emerald-600">
                    <i data-lucide="calendar" class="w-3.5 h-3.5 mr-1.5"></i>
                    Ciclo: Año 1 (2025 - 2026)
                </span>
                
                <!-- Botón de volver al menú Principal -->
                <div class="flex items-center gap-3">
                    <a href="<?php echo $ruta_menu_principal; ?>" class="inline-flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium text-slate-200 bg-slate-800 hover:bg-slate-700 hover:text-white rounded-lg border border-slate-700 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Volver al menú Principal</span>
                    </a>
                </div>
            
            </div>
        
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL IMPRIMIBLE -->
    <main id="contenidoImprimible" class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

        <!-- SECCIÓN 1: CABECERA DEL PROYECTO Y PARÁMETROS -->
        <section class="bg-white rounded-xl p-5 border border-slate-200 card-shadow">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-slate-100 pb-4 mb-4 gap-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                        <i data-lucide="file-spreadsheet" class="w-5 h-5 text-emerald-600"></i>
                        Registro de Costos de Cultivo - AÑO 1
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Captura mensual desglosada por concepto técnico e indicadores de rentabilidad agrícola</p>
                </div>

                <!-- ACCIONES RÁPIDAS DEL FORMULARIO -->
                <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                    <button id="btnDemo" onclick="cargarValoresEjemplo()" class="flex-1 md:flex-none inline-flex items-center justify-center px-3 py-2 text-xs font-semibold rounded-lg text-emerald-700 bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 transition-all">
                        <i data-lucide="database" class="w-3.5 h-3.5 mr-1.5"></i> Cargar Datos Excel
                    </button>
                    <button id="btnPdf" onclick="generarPDF()" class="flex-1 md:flex-none inline-flex items-center justify-center px-3 py-2 text-xs font-semibold rounded-lg text-red-700 bg-red-50 border border-red-200 hover:bg-red-100 transition-all">
                        <i data-lucide="file-down" class="w-3.5 h-3.5 mr-1.5"></i> Exportar PDF
                    </button>
                    <button id="btnReset" onclick="limpiarFormulario()" class="flex-1 md:flex-none inline-flex items-center justify-center px-3 py-2 text-xs font-semibold rounded-lg text-slate-600 bg-slate-100 border border-slate-200 hover:bg-slate-200 transition-all">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5 mr-1.5"></i> Limpiar
                    </button>
                </div>
            </div>

            <!-- ENTRADA DE PARÁMETROS DE PRODUCCIÓN -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 bg-slate-50 p-4 rounded-lg border border-slate-200">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nombre del Cultivo / Proyecto</label>
                    <input type="text" id="nombreProyecto" value="Aguacate - Proyecto Tipo A" class="w-full text-xs font-medium border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Superficie (Hectáreas)</label>
                    <input type="number" id="superficieHa" value="1" min="0.1" step="0.1" class="w-full text-xs font-medium border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none" oninput="calcularTotalesGenerales()">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Rendimiento Probable (ton/ha)</label>
                    <div class="relative">
                        <input type="number" id="rendimientoProbable" value="0.00" min="0" step="0.1" class="w-full text-xs font-medium border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none pr-12" oninput="calcularTotalesGenerales()">
                        <span class="absolute right-3 top-2 text-xs text-slate-400 font-medium">ton/ha</span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Precio Probable ($/ton)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-xs text-slate-400 font-medium">$</span>
                        <input type="number" id="precioProbable" value="0.00" min="0" step="100" class="w-full text-xs font-medium border border-slate-300 rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none pl-7" oninput="calcularTotalesGenerales()">
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 2: TARJETAS DE MÉTRICAS E INDICADORES (KPIs) -->
        <section class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
            <div class="bg-white p-3.5 rounded-xl border border-slate-200 card-shadow">
                <p class="text-[11px] font-medium text-slate-500 uppercase tracking-wide">Costo Total ($/ha)</p>
                <p class="text-base font-bold text-slate-900 mt-1" id="kpiCostoTotal">$0.00</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Financiable + No Fin.</p>
            </div>

            <div class="bg-white p-3.5 rounded-xl border border-slate-200 card-shadow">
                <p class="text-[11px] font-medium text-slate-500 uppercase tracking-wide">Ingreso Probable</p>
                <p class="text-base font-bold text-emerald-600 mt-1" id="kpiIngresoProbable">$0.00</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Rend. x Precio</p>
            </div>

            <div class="bg-white p-3.5 rounded-xl border border-slate-200 card-shadow">
                <p class="text-[11px] font-medium text-slate-500 uppercase tracking-wide">Utilidad Probable</p>
                <p class="text-base font-bold text-slate-900 mt-1" id="kpiUtilidadProbable">$0.00</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Ingreso - Costo Total</p>
            </div>

            <div class="bg-white p-3.5 rounded-xl border border-slate-200 card-shadow">
                <p class="text-[11px] font-medium text-slate-500 uppercase tracking-wide">Relación B/C</p>
                <p class="text-base font-bold text-blue-600 mt-1" id="kpiRelacionBC">0.00</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Ingresos / Costos</p>
            </div>

            <div class="bg-white p-3.5 rounded-xl border border-slate-200 card-shadow">
                <p class="text-[11px] font-medium text-slate-500 uppercase tracking-wide">Punto Equilibrio</p>
                <p class="text-base font-bold text-amber-600 mt-1" id="kpiPuntoEquilibrio">0.00 <span class="text-xs font-normal">ton</span></p>
                <p class="text-[10px] text-slate-400 mt-0.5">Costo / Precio ton</p>
            </div>

            <div class="bg-white p-3.5 rounded-xl border border-slate-200 card-shadow">
                <p class="text-[11px] font-medium text-slate-500 uppercase tracking-wide">Total Jornales</p>
                <p class="text-base font-bold text-indigo-600 mt-1" id="kpiTotalJornales">0</p>
                <p class="text-[10px] text-slate-400 mt-0.5">Días de trabajo/ha</p>
            </div>
        </section>

        <!-- SECCIÓN 3: TABLA INTERACTIVA DE COSTOS (MATRIZ MENSUAL) -->
        <section class="bg-white rounded-xl border border-slate-200 card-shadow overflow-hidden">
            <div class="p-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-sm text-slate-800 flex items-center gap-2">
                        <i data-lucide="table" class="w-4 h-4 text-emerald-600"></i>
                        Matriz Desglosada por Mes (Mayo 2025 - Abril 2026)
                    </h3>
                    <p class="text-xs text-slate-500">Ingrese las erogaciones mensuales en pesos mexicanos ($MXN) para cada rubro de producción.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse min-w-[1200px]">
                    <thead>
                        <tr class="bg-slate-100 text-slate-700 font-semibold uppercase text-[10px] border-b border-slate-200">
                            <th class="p-3 sticky left-0 bg-slate-100 z-10 w-48 border-r border-slate-200">Concepto de Gasto</th>
                            <th class="p-2 text-center w-28">Financiamiento</th>
                            <th class="p-2 text-center w-20">Jornales</th>
                            <!-- MESES DEL CICLO AÑO 1 -->
                            <th class="p-2 text-right">May</th>
                            <th class="p-2 text-right">Jun</th>
                            <th class="p-2 text-right">Jul</th>
                            <th class="p-2 text-right">Ago</th>
                            <th class="p-2 text-right">Sep</th>
                            <th class="p-2 text-right">Oct</th>
                            <th class="p-2 text-right">Nov</th>
                            <th class="p-2 text-right">Dic</th>
                            <th class="p-2 text-right">Ene</th>
                            <th class="p-2 text-right">Feb</th>
                            <th class="p-2 text-right">Mar</th>
                            <th class="p-2 text-right">Abr</th>
                            <th class="p-3 text-right font-bold text-emerald-800 bg-emerald-50/50 border-l border-slate-200">Total Rubro ($)</th>
                        </tr>
                    </thead>
                    <tbody id="tablaCuerpo" class="divide-y divide-slate-200">
                        <!-- Las filas de conceptos se generan dinámicamente -->
                    </tbody>
                    <tfoot>
                        <!-- FILA DE TOTALES CALCULADOS EN TIEMPO REAL -->
                        <tr class="bg-emerald-50/70 font-bold text-slate-900 border-t-2 border-emerald-600">
                            <td class="p-3 sticky left-0 bg-emerald-50/90 z-10 border-r border-slate-200 text-emerald-950">
                                TOTALES (Financiable)
                            </td>
                            <td class="p-2 text-center text-[10px] text-emerald-800">SUMATORIA</td>
                            <td class="p-2 text-center font-bold text-indigo-700" id="footJornales">0</td>
                            
                            <!-- Totales por mes -->
                            <td class="p-2 text-right" id="totalMes0">$0</td>
                            <td class="p-2 text-right" id="totalMes1">$0</td>
                            <td class="p-2 text-right" id="totalMes2">$0</td>
                            <td class="p-2 text-right" id="totalMes3">$0</td>
                            <td class="p-2 text-right" id="totalMes4">$0</td>
                            <td class="p-2 text-right" id="totalMes5">$0</td>
                            <td class="p-2 text-right" id="totalMes6">$0</td>
                            <td class="p-2 text-right" id="totalMes7">$0</td>
                            <td class="p-2 text-right" id="totalMes8">$0</td>
                            <td class="p-2 text-right" id="totalMes9">$0</td>
                            <td class="p-2 text-right" id="totalMes10">$0</td>
                            <td class="p-2 text-right" id="totalMes11">$0</td>

                            <!-- Gran Total Financiable -->
                            <td class="p-3 text-right font-bold text-emerald-900 bg-emerald-100 text-sm border-l border-emerald-300" id="granTotalFinanciable">
                                $0.00
                            </td>
                        </tr>
                        <!-- FILA RESUMEN NO FINANCIABLE Y TOTAL GENERAL -->
                        <tr class="bg-slate-100 text-xs font-semibold">
                            <td colspan="15" class="p-2.5 text-right text-slate-600 border-r border-slate-200">
                                Total Costos No Financiables:
                            </td>
                            <td class="p-2.5 text-right font-bold text-amber-700 bg-amber-50" id="granTotalNoFinanciable">
                                $0.00
                            </td>
                        </tr>
                        <tr class="bg-slate-800 text-white font-bold text-sm">
                            <td colspan="15" class="p-3 text-right tracking-wider uppercase">
                                GRAN TOTAL DE COSTOS (AÑO 1):
                            </td>
                            <td class="p-3 text-right font-bold text-emerald-400 bg-slate-900" id="granTotalGeneral">
                                $0.00
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        <!-- BARRA DE ACCIONES FINALES Y FLUJO -->
        <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 bg-white p-4 rounded-xl border border-slate-200 gap-4 card-shadow">
            <div class="flex items-center gap-2">
                <i data-lucide="info" class="w-4 h-4 text-emerald-600 flex-shrink-0"></i>
                <span>Los datos ingresados formarán la base financiera para la simulación multianual del proyecto.</span>
            </div>
            
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto justify-end">
                <button onclick="guardarYFinalizar()" class="flex-1 sm:flex-none px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white font-semibold rounded-lg shadow-sm transition-all flex items-center justify-center gap-2">
                    <i data-lucide="check-square" class="w-4 h-4 text-emerald-400"></i> Guardar y Finalizar
                </button>

                <button onclick="guardarYContinuarAno2()" class="flex-1 sm:flex-none px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-lg shadow-sm transition-all flex items-center justify-center gap-2">
                    <i data-lucide="arrow-right-circle" class="w-4 h-4"></i> Guardar y Continuar a Año 2
                </button>
            </div>
        </div>

    </main>

    <!-- MODAL DE FINALIZACIÓN Y REDIRECCIÓN AL MENÚ PRINCIPAL -->
    <div id="modalFinalizar" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100 transform transition-all">
            <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mb-4 mx-auto">
                <i data-lucide="check" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-center text-slate-800">¡Proyección Guardada con Éxito!</h3>
            <p class="text-xs text-slate-500 text-center mt-1">Los datos correspondientes al <strong>Año 1</strong> se han almacenado correctamente en el sistema <strong>AGROCOSTOS</strong>.</p>
            
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 mt-4 space-y-2 text-xs">
                <div class="flex justify-between text-slate-600">
                    <span>Cultivo:</span>
                    <strong class="text-slate-800" id="modalCultivo">-</strong>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Costo Total Año 1:</span>
                    <strong class="text-slate-900 font-bold" id="modalCostoTotal">$0.00</strong>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Jornales Totales:</span>
                    <strong class="text-indigo-600" id="modalJornales">0</strong>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-2">
                <button onclick="generarPDF()" class="w-full py-2.5 px-4 bg-red-50 text-red-700 font-semibold rounded-lg hover:bg-red-100 transition-colors flex items-center justify-center text-xs gap-2 border border-red-200">
                    <i data-lucide="download" class="w-4 h-4"></i> Descargar Comprobante en PDF
                </button>
                <a href="<?php echo $ruta_menu_principal; ?>" class="w-full py-2.5 px-4 bg-emerald-600 text-white font-semibold rounded-lg hover:bg-emerald-700 transition-colors text-xs flex items-center justify-center gap-2">
                    <i data-lucide="home" class="w-4 h-4"></i> Ir al Menú Principal
                </a>
            </div>
        </div>
    </div>

    <!-- TOAST DE NOTIFICACIÓN -->
    <div id="toast" class="fixed bottom-5 right-5 z-50 transform translate-y-20 opacity-0 transition-all duration-300 ease-in-out">
        <div class="bg-slate-800 text-white px-4 py-3 rounded-lg shadow-xl flex items-center space-x-3 border border-slate-700">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-400" id="toastIcon"></i>
            <span id="toastMsg" class="text-xs font-medium">Operación realizada con éxito.</span>
        </div>
    </div>

    <!-- SCRIPT DE LÓGICA DE NEGOCIO Y CÁLCULOS AGROCOSTOS -->
    <script>
        const CONCEPTOS = [
            "PREPARACIÓN DEL TERRENO",
            "SIEMBRA",
            "FERTILIZACIÓN",
            "LABORES CULTURALES",
            "RIEGOS",
            "CONTROL DE PLAGAS, MALEZAS Y ENF",
            "DIVERSOS"
        ];

        const MESES_COUNT = 12;

        const DATOS_EXCEL_DEMO = {
            rendimiento: 0, 
            precio: 35000,   
            superficie: 1,
            conceptos: [
                {
                    nombre: "PREPARACIÓN DEL TERRENO",
                    financiable: "Financiable",
                    jornales: 15,
                    meses: [12000, 8000, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0]
                },
                {
                    nombre: "SIEMBRA",
                    financiable: "Financiable",
                    jornales: 25,
                    meses: [0, 45000, 5000, 0, 0, 0, 0, 0, 0, 0, 0, 0]
                },
                {
                    nombre: "FERTILIZACIÓN",
                    financiable: "Financiable",
                    jornales: 10,
                    meses: [0, 2000, 3500, 3500, 4000, 4000, 4000, 4500, 4500, 5000, 5000, 5000]
                },
                {
                    nombre: "LABORES CULTURALES",
                    financiable: "Financiable",
                    jornales: 30,
                    meses: [1000, 1500, 1500, 2000, 2000, 2000, 2000, 2000, 2500, 2500, 2500, 2500]
                },
                {
                    nombre: "RIEGOS",
                    financiable: "Financiable",
                    jornales: 12,
                    meses: [500, 800, 1000, 1000, 1200, 1200, 1500, 1500, 1500, 1500, 1500, 1500]
                },
                {
                    nombre: "CONTROL DE PLAGAS, MALEZAS Y ENF",
                    financiable: "Financiable",
                    jornales: 18,
                    meses: [0, 1200, 1800, 2200, 2200, 2500, 2500, 3000, 3000, 3000, 3000, 3000]
                },
                {
                    nombre: "DIVERSOS",
                    financiable: "No Financiable",
                    jornales: 5,
                    meses: [500, 500, 500, 500, 500, 500, 500, 500, 500, 500, 500, 500]
                }
            ]
        };

        window.addEventListener('DOMContentLoaded', () => {
            renderizarTablaFormulario();
            calcularTotalesGenerales();
            lucide.createIcons();
        });

        function renderizarTablaFormulario() {
            const tbody = document.getElementById('tablaCuerpo');
            tbody.innerHTML = '';

            CONCEPTOS.forEach((concepto, idx) => {
                const tr = document.createElement('tr');
                tr.className = "hover:bg-slate-50 transition-colors";

                let html = `
                    <td class="p-3 font-semibold text-slate-800 sticky left-0 bg-white z-10 border-r border-slate-200">
                        ${concepto}
                    </td>
                    <td class="p-2 text-center">
                        <select id="tipoFinanciamiento_${idx}" onchange="calcularTotalesGenerales()" class="text-[11px] font-medium border border-slate-300 rounded px-1.5 py-1 bg-white focus:ring-1 focus:ring-emerald-500">
                            <option value="Financiable" selected>Financiable</option>
                            <option value="No Financiable">No Financiable</option>
                        </select>
                    </td>
                    <td class="p-2">
                        <input type="number" id="jornales_${idx}" value="0" min="0" oninput="calcularTotalesGenerales()" class="w-full text-center text-xs font-semibold border border-slate-300 rounded px-1.5 py-1 focus:ring-1 focus:ring-emerald-500">
                    </td>
                `;

                for (let m = 0; m < MESES_COUNT; m++) {
                    html += `
                        <td class="p-1">
                            <input type="number" 
                                   id="val_${idx}_${m}" 
                                   value="0" 
                                   min="0" 
                                   step="50" 
                                   oninput="actualizarSumatoriaRenglon(${idx}); calcularTotalesGenerales();" 
                                   class="w-full text-right text-xs border border-slate-200 rounded px-1.5 py-1 focus:border-emerald-500 focus:bg-emerald-50/30 focus:outline-none transition-all">
                        </td>
                    `;
                }

                html += `
                    <td class="p-3 text-right font-bold text-slate-900 bg-slate-50 border-l border-slate-200" id="totalRenglon_${idx}">
                        $0.00
                    </td>
                `;

                tr.innerHTML = html;
                tbody.appendChild(tr);
            });
        }

        function actualizarSumatoriaRenglon(idxConcepto) {
            let suma = 0;
            for (let m = 0; m < MESES_COUNT; m++) {
                const val = parseFloat(document.getElementById(`val_${idxConcepto}_${m}`).value) || 0;
                suma += val;
            }
            document.getElementById(`totalRenglon_${idxConcepto}`).innerText = formatearMoneda(suma);
            return suma;
        }

        function calcularTotalesGenerales() {
            const totalesPorMes = new Array(MESES_COUNT).fill(0);
            let granTotalFinanciable = 0;
            let granTotalNoFinanciable = 0;
            let totalJornales = 0;

            CONCEPTOS.forEach((_, idx) => {
                const tipoFinanciamiento = document.getElementById(`tipoFinanciamiento_${idx}`).value;
                const jornales = parseInt(document.getElementById(`jornales_${idx}`).value) || 0;
                totalJornales += jornales;

                let sumaRenglon = 0;
                for (let m = 0; m < MESES_COUNT; m++) {
                    const valor = parseFloat(document.getElementById(`val_${idx}_${m}`).value) || 0;
                    sumaRenglon += valor;

                    if (tipoFinanciamiento === "Financiable") {
                        totalesPorMes[m] += valor;
                    }
                }

                if (tipoFinanciamiento === "Financiable") {
                    granTotalFinanciable += sumaRenglon;
                } else {
                    granTotalNoFinanciable += sumaRenglon;
                }

                document.getElementById(`totalRenglon_${idx}`).innerText = formatearMoneda(sumaRenglon);
            });

            for (let m = 0; m < MESES_COUNT; m++) {
                document.getElementById(`totalMes${m}`).innerText = formatearMoneda(totalesPorMes[m]);
            }

            document.getElementById('footJornales').innerText = totalJornales;
            document.getElementById('granTotalFinanciable').innerText = formatearMoneda(granTotalFinanciable);
            document.getElementById('granTotalNoFinanciable').innerText = formatearMoneda(granTotalNoFinanciable);

            const costoTotalGeneral = granTotalFinanciable + granTotalNoFinanciable;
            document.getElementById('granTotalGeneral').innerText = formatearMoneda(costoTotalGeneral);

            const rendimientoProbable = parseFloat(document.getElementById('rendimientoProbable').value) || 0;
            const precioProbable = parseFloat(document.getElementById('precioProbable').value) || 0;

            const ingresoProbable = rendimientoProbable * precioProbable;
            const utilidadProbable = ingresoProbable - costoTotalGeneral;
            const relacionBC = costoTotalGeneral > 0 ? (ingresoProbable / costoTotalGeneral) : 0;
            const puntoEquilibrio = precioProbable > 0 ? (costoTotalGeneral / precioProbable) : 0;

            document.getElementById('kpiCostoTotal').innerText = formatearMoneda(costoTotalGeneral);
            document.getElementById('kpiIngresoProbable').innerText = formatearMoneda(ingresoProbable);
            
            const elUtilidad = document.getElementById('kpiUtilidadProbable');
            elUtilidad.innerText = formatearMoneda(utilidadProbable);
            if (utilidadProbable < 0) {
                elUtilidad.className = "text-base font-bold text-red-600 mt-1";
            } else {
                elUtilidad.className = "text-base font-bold text-emerald-600 mt-1";
            }

            document.getElementById('kpiRelacionBC').innerText = relacionBC.toFixed(2);
            document.getElementById('kpiPuntoEquilibrio').innerHTML = `${puntoEquilibrio.toFixed(2)} <span class="text-xs font-normal text-slate-500">ton</span>`;
            document.getElementById('kpiTotalJornales').innerText = totalJornales;
        }

        function cargarValoresEjemplo() {
            document.getElementById('rendimientoProbable').value = DATOS_EXCEL_DEMO.rendimiento;
            document.getElementById('precioProbable').value = DATOS_EXCEL_DEMO.precio;
            document.getElementById('superficieHa').value = DATOS_EXCEL_DEMO.superficie;

            DATOS_EXCEL_DEMO.conceptos.forEach((item, idx) => {
                document.getElementById(`tipoFinanciamiento_${idx}`).value = item.financiable;
                document.getElementById(`jornales_${idx}`).value = item.jornales;

                for (let m = 0; m < MESES_COUNT; m++) {
                    document.getElementById(`val_${idx}_${m}`).value = item.meses[m];
                }
            });

            calcularTotalesGenerales();
            mostrarToast("Datos cargados desde Excel de Aguacate (Año 1).");
        }

        function limpiarFormulario() {
            document.getElementById('rendimientoProbable').value = "0.00";
            document.getElementById('precioProbable').value = "0.00";

            CONCEPTOS.forEach((_, idx) => {
                document.getElementById(`tipoFinanciamiento_${idx}`).value = "Financiable";
                document.getElementById(`jornales_${idx}`).value = 0;

                for (let m = 0; m < MESES_COUNT; m++) {
                    document.getElementById(`val_${idx}_${m}`).value = 0;
                }
            });

            calcularTotalesGenerales();
            mostrarToast("Campos reseteados a 0.");
        }

        function generarPDF() {
            mostrarToast("Generando reporte PDF...");
            
            const elemento = document.getElementById('contenidoImprimible');
            const nombreCultivo = document.getElementById('nombreProyecto').value || 'Proyecto_Agricola';

            const opciones = {
                margin:       [10, 10, 10, 10],
                filename:     `AGROCOSTOS_Proyeccion_Ano1_${nombreCultivo.replace(/\s+/g, '_')}.pdf`,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' }
            };

            html2pdf().set(opciones).from(elemento).save().then(() => {
                mostrarToast("Documento PDF generado y descargado.");
            });
        }

        function guardarYFinalizar() {
            guardarEnStorage();

            document.getElementById('modalCultivo').innerText = document.getElementById('nombreProyecto').value;
            document.getElementById('modalCostoTotal').innerText = document.getElementById('kpiCostoTotal').innerText;
            document.getElementById('modalJornales').innerText = document.getElementById('kpiTotalJornales').innerText;

            document.getElementById('modalFinalizar').classList.remove('hidden');
        }

        function guardarYContinuarAno2() {
            guardarEnStorage();
            mostrarToast("Datos del Año 1 guardados. Redirigiendo a Año 2...");
            setTimeout(() => {
                window.location.href = "registro_agrocostos_ano2.php";
            }, 1500);
        }

        function guardarEnStorage() {
            const dataToSave = {
                proyecto: document.getElementById('nombreProyecto').value,
                superficie: parseFloat(document.getElementById('superficieHa').value),
                costoTotal: document.getElementById('kpiCostoTotal').innerText,
                jornales: document.getElementById('kpiTotalJornales').innerText,
                fecha: new Date().toISOString()
            };
            localStorage.setItem('agrocostos_ano1', JSON.stringify(dataToSave));
        }

        function irAlMenuPrincipal() {
            window.location.href = "<?php echo $ruta_menu_principal; ?>";
        }

        function formatearMoneda(cantidad) {
            return new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(cantidad);
        }

        function mostrarToast(mensaje) {
            const toast = document.getElementById('toast');
            document.getElementById('toastMsg').innerText = mensaje;
            
            toast.classList.remove('translate-y-20', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');

            setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3000);
        }
    </script>
</body>
</html>