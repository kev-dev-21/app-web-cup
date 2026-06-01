<!DOCTYPE html>

<html class="light" lang="es"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>CUP Admission - Validation Queue</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&amp;family=Source+Sans+3:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "outline-variant": "#c4c6cf",
                        "surface-container-high": "#e2ebdf",
                        "on-surface-variant": "#44474e",
                        "error": "#ba1a1a",
                        "cerulean": "#457b9d",
                        "on-secondary-fixed": "#410007",
                        "secondary-fixed": "#ffdad8",
                        "surface-dim": "#d4ddd1",
                        "inverse-on-surface": "#eaf3e7",
                        "tertiary-fixed": "#c7e7ff",
                        "primary-container": "#1d3557",
                        "frosted-blue": "#a8dadc",
                        "primary-fixed": "#d5e3ff",
                        "honeydew": "#f1faee",
                        "oxford-navy": "#1d3557",
                        "on-primary": "#ffffff",
                        "on-tertiary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "outline": "#74777f",
                        "on-secondary-fixed-variant": "#92001c",
                        "surface-variant": "#dce5d9",
                        "on-secondary": "#ffffff",
                        "on-primary-container": "#879ec6",
                        "on-error-container": "#93000a",
                        "primary": "#031f41",
                        "background": "#f3fcf0",
                        "tertiary-fixed-dim": "#98cdf2",
                        "error-container": "#ffdad6",
                        "surface-container": "#e7f0e5",
                        "secondary-container": "#db313f",
                        "secondary": "#b7102a",
                        "tertiary-container": "#003953",
                        "on-tertiary-container": "#6fa4c7",
                        "surface-container-highest": "#dce5d9",
                        "surface-container-low": "#edf6ea",
                        "on-error": "#ffffff",
                        "primary-fixed-dim": "#b0c7f1",
                        "surface": "#f3fcf0",
                        "secondary-fixed-dim": "#ffb3b1",
                        "on-surface": "#161d16",
                        "on-primary-fixed": "#001b3c",
                        "punch-red": "#e63946",
                        "on-primary-fixed-variant": "#30476a",
                        "surface-tint": "#485f84",
                        "surface-bright": "#f3fcf0",
                        "on-background": "#161d16",
                        "on-secondary-container": "#fffbff",
                        "inverse-surface": "#2a322b",
                        "tertiary": "#002234",
                        "on-tertiary-fixed-variant": "#064c6b",
                        "on-tertiary-fixed": "#001e2e",
                        "inverse-primary": "#b0c7f1"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-desktop": "40px",
                        "gutter": "24px",
                        "margin-mobile": "16px",
                        "container-max-width": "1200px",
                        "unit": "8px"
                    },
                    "fontFamily": {
                        "headline-md": ["Inter"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "label-lg": ["Inter"],
                        "display-lg": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-lg": ["Inter"]
                    },
                    "fontSize": {
                        "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "body-md": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "body-lg": ["18px", { "lineHeight": "28px", "fontWeight": "400" }],
                        "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "label-lg": ["14px", { "lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600" }],
                        "display-lg": ["48px", { "lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "label-sm": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "500" }],
                        "headline-lg": ["32px", { "lineHeight": "40px", "fontWeight": "600" }]
                    }
                }
            }
        }
    </script>
<style>
        body { font-family: 'Source Sans 3', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Sora', sans-serif; letter-spacing: -0.01em; }
    </style>
</head>
<body class="flex flex-row min-h-screen w-screen overflow-hidden bg-cover bg-center" style='background-image: url("{{ asset('assets/images/img_43d420b17b.png') }}");'>
<div class="absolute inset-0 bg-gradient-to-br from-[#0f172a]/60 to-[#1d3557]/80 z-0"></div>
<!-- SideNavBar -->
<nav class="w-64 h-screen flex flex-col justify-between p-5 text-white flex-shrink-0 relative z-10 bg-white/5 backdrop-blur-2xl border-r border-white/10 shadow-2xl">
<div>
<!-- Brand Header -->
<div class="flex items-center gap-3 mb-8">
<img alt="CUP FICCT Admin Logo" class="w-10 h-10 object-contain bg-white/20 backdrop-blur-md rounded-xl p-1 shadow-sm" src="{{ asset('assets/images/img_73fc17a307.png') }}"/>
<div>
<h1 class="text-lg font-bold">CUP - FICCT</h1>
<p class="text-xs text-white/70">FICCT Admin Portal</p>
</div>
</div>
<!-- Navigation Links -->
<div class="flex flex-col gap-2 mt-6">
<a class="flex items-center gap-3 bg-white/20 text-white rounded-xl px-4 py-3 duration-150 ease-in-out backdrop-blur-md shadow-sm border border-white/10" href="#">
<span class="material-symbols-outlined" data-icon="dashboard" data-weight="fill" style="font-variation-settings: 'FILL' 1;">dashboard</span>
<span class="text-sm font-semibold">Bandeja de Validación</span>
</a>
<a class="flex items-center gap-3 text-white/70 hover:text-white px-4 py-3 transition-colors hover:bg-white/10 rounded-xl" href="#">
<span class="material-symbols-outlined" data-icon="how_to_reg">how_to_reg</span>
<span class="text-sm font-semibold">Postulantes Aprobados</span>
</a>
<a class="flex items-center gap-3 text-white/70 hover:text-white px-4 py-3 transition-colors hover:bg-white/10 rounded-xl" href="#">
<span class="material-symbols-outlined" data-icon="school">school</span>
<span class="text-sm font-semibold">Solicitudes Rechazadas</span>
</a>
<a class="flex items-center gap-3 text-white/70 hover:text-white px-4 py-3 transition-colors hover:bg-white/10 rounded-xl" href="#">
<span class="material-symbols-outlined" data-icon="payments">payments</span>
<span class="text-sm font-semibold">Reportes de Pago</span>
</a>
<a class="flex items-center gap-3 text-white/70 hover:text-white px-4 py-3 mt-4 border-t border-white/10 pt-4 transition-colors hover:bg-white/10 rounded-xl" href="#">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
<span class="text-sm font-semibold">Settings</span>
</a>
</div>
</div>
<!-- Footer Profile -->
<div class="mt-auto border-t border-white/10 pt-4">
<div class="flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-8 h-8 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-white border border-white/10 shadow-sm">
<span class="material-symbols-outlined text-sm">account_circle</span>
</div>
<div>
<p class="text-sm font-semibold text-white">Cajero Central</p>
<p class="text-[10px] text-white/70">Administrator</p>
</div>
</div>
<form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
@csrf
<button type="submit" class="text-white/70 hover:text-white transition-colors flex items-center justify-center p-1 rounded-lg hover:bg-white/10">
<span class="material-symbols-outlined text-xl" data-icon="logout">logout</span>
</button>
</form>
</div>
</div>
</nav>
<!-- Main Workspace -->
<main class="flex-1 h-screen flex flex-col p-8 overflow-y-auto relative z-10">
<!-- Top Controls Grid -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 w-full mb-6">
<div class="flex items-center gap-4">
<h2 class="text-2xl font-bold text-white text-left">Bandeja de Validación de Pagos</h2>
<span class="bg-amber-400/20 text-amber-300 text-xs font-medium px-3 py-1 rounded-full shadow-sm border border-amber-400/40 backdrop-blur-md">14 Pendientes</span>
</div>
<div class="relative w-full md:w-72">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-white/70 text-lg">search</span>
<input class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-xl px-4 py-2.5 pl-10 text-white placeholder-gray-300 w-full focus:outline-none focus:border-white/40 focus:ring-1 focus:ring-white/30 transition-all" placeholder="Buscar por CI o Nombre..." type="text"/>
</div>
</div>
<!-- Dashboard Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
<div class="bg-blue-500/10 backdrop-blur-2xl border border-blue-500/30 rounded-2xl p-4 text-blue-100 flex items-center justify-between">
<div>
<p class="text-xs font-semibold text-blue-200 uppercase tracking-wider">Total Hoy</p>
<p class="text-3xl font-bold text-white mt-1">42</p>
</div>
<div class="w-12 h-12 rounded-2xl bg-blue-500/20 border border-blue-400/30 flex items-center justify-center text-blue-200">
<span class="material-symbols-outlined text-2xl" data-icon="analytics">analytics</span>
</div>
</div>
<div class="bg-orange-500/10 backdrop-blur-2xl border border-orange-500/30 rounded-2xl p-4 text-orange-100 flex items-center justify-between">
<div>
<p class="text-xs font-semibold text-orange-200 uppercase tracking-wider">Pendientes</p>
<p class="text-3xl font-bold text-white mt-1">14</p>
</div>
<div class="w-12 h-12 rounded-2xl bg-orange-500/20 border border-orange-400/30 flex items-center justify-center text-orange-200">
<span class="material-symbols-outlined text-2xl" data-icon="pending_actions">pending_actions</span>
</div>
</div>
<div class="bg-emerald-500/10 backdrop-blur-2xl border border-emerald-500/30 rounded-2xl p-4 text-emerald-100 flex items-center justify-between">
<div>
<p class="text-xs font-semibold text-emerald-200 uppercase tracking-wider">Procesados</p>
<p class="text-3xl font-bold text-white mt-1">28</p>
</div>
<div class="w-12 h-12 rounded-2xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-200">
<span class="material-symbols-outlined text-2xl" data-icon="check_circle">check_circle</span>
</div>
</div>
</div>
<!-- Main Table Card -->
<div class="w-full bg-white/5 backdrop-blur-3xl border border-white/10 rounded-3xl shadow-[0_8px_32px_rgba(0,0,0,0.3)] p-6 relative flex flex-col overflow-hidden">
<div class="pb-5 border-b border-white/10 flex justify-between items-center">
<h3 class="text-lg font-bold text-white">Cola de Validación</h3>
<div class="flex gap-2">
<button class="p-2 text-white/70 hover:bg-white/10 rounded-xl transition-colors backdrop-blur-md" title="Filtrar">
<span class="material-symbols-outlined text-lg" data-icon="filter_list">filter_list</span>
</button>
<button class="p-2 text-white/70 hover:bg-white/10 rounded-xl transition-colors backdrop-blur-md" title="Actualizar">
<span class="material-symbols-outlined text-lg" data-icon="refresh">refresh</span>
</button>
</div>
</div>
<div class="overflow-x-auto mt-4">
<table class="w-full text-left border-collapse">
<thead>
<tr>
<th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider border-b border-white/10 pb-3">Postulante</th>
<th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider border-b border-white/10 pb-3">Carrera</th>
<th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider border-b border-white/10 pb-3">Método</th>
<th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider border-b border-white/10 pb-3">Monto</th>
<th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider border-b border-white/10 pb-3">Estado</th>
<th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider border-b border-white/10 pb-3 text-right">Acción</th>
</tr>
</thead>
<tbody class="text-sm text-white/90">
<!-- Row 1 -->
<tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
<td class="px-6 py-4">
<div class="font-medium text-white">Juan Manuel Perez</div>
<div class="text-xs text-white/70 mt-1">CI: 8742910</div>
</td>
<td class="px-6 py-4 text-white/90">Ingeniería de Sistemas</td>
<td class="px-6 py-4">
<div class="flex items-center gap-2 text-white/90">
<span class="material-symbols-outlined text-sm text-blue-300">credit_card</span>
                                        Tarjeta (Stripe)
                                    </div>
</td>
<td class="px-6 py-4 font-medium text-white">Bs. 350</td>
<td class="px-6 py-4">
<span class="inline-flex items-center bg-amber-400/20 border border-amber-400/40 text-amber-300 px-3 py-1 rounded-full text-xs font-medium backdrop-blur-md">
<span class="w-1.5 h-1.5 rounded-full bg-amber-400 mr-1.5 shadow-[0_0_5px_rgba(251,191,36,0.8)]"></span>
                                        Pendiente
                                    </span>
</td>
<td class="px-6 py-4 text-right">
<button class="bg-blue-500/20 hover:bg-blue-500/40 border border-blue-400/50 text-blue-100 rounded-xl px-4 py-2 transition-all backdrop-blur-lg shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                                        Validar
                                    </button>
</td>
</tr>
<!-- Row 2 -->
<tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
<td class="px-6 py-4">
<div class="font-medium text-white">Ana Sofia Gomez</div>
<div class="text-xs text-white/70 mt-1">CI: 9234105</div>
</td>
<td class="px-6 py-4 text-white/90">Ingeniería Informática</td>
<td class="px-6 py-4">
<div class="flex items-center gap-2 text-white/90">
<span class="material-symbols-outlined text-sm text-white/70">account_balance</span>
                                        Transferencia
                                    </div>
</td>
<td class="px-6 py-4 font-medium text-white">Bs. 350</td>
<td class="px-6 py-4">
<span class="inline-flex items-center bg-amber-400/20 border border-amber-400/40 text-amber-300 px-3 py-1 rounded-full text-xs font-medium backdrop-blur-md">
<span class="w-1.5 h-1.5 rounded-full bg-amber-400 mr-1.5 shadow-[0_0_5px_rgba(251,191,36,0.8)]"></span>
                                        Pendiente
                                    </span>
</td>
<td class="px-6 py-4 text-right">
<button class="bg-blue-500/20 hover:bg-blue-500/40 border border-blue-400/50 text-blue-100 rounded-xl px-4 py-2 transition-all backdrop-blur-lg shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                                        Validar
                                    </button>
</td>
</tr>
<!-- Row 3 -->
<tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
<td class="px-6 py-4">
<div class="font-medium text-white">Carlos Eduardo Rojas</div>
<div class="text-xs text-white/70 mt-1">CI: 5612390</div>
</td>
<td class="px-6 py-4 text-white/90">Ingeniería de Redes</td>
<td class="px-6 py-4">
<div class="flex items-center gap-2 text-white/90">
<span class="material-symbols-outlined text-sm text-blue-300">credit_card</span>
                                        Tarjeta (WebPay)
                                    </div>
</td>
<td class="px-6 py-4 font-medium text-white">Bs. 350</td>
<td class="px-6 py-4">
<span class="inline-flex items-center bg-rose-400/20 border border-rose-400/40 text-rose-300 px-3 py-1 rounded-full text-xs font-medium backdrop-blur-md">
<span class="w-1.5 h-1.5 rounded-full bg-rose-400 mr-1.5 shadow-[0_0_5px_rgba(244,63,94,0.8)]"></span>
                                        Revisión
                                    </span>
</td>
<td class="px-6 py-4 text-right">
<button class="bg-blue-500/20 hover:bg-blue-500/40 border border-blue-400/50 text-blue-100 rounded-xl px-4 py-2 transition-all backdrop-blur-lg shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                                        Validar
                                    </button>
</td>
</tr>
<!-- Row 4 -->
<tr class="hover:bg-white/5 transition-colors">
<td class="px-6 py-4">
<div class="font-medium text-white">María Fernanda Lopez</div>
<div class="text-xs text-white/70 mt-1">CI: 1029384</div>
</td>
<td class="px-6 py-4 text-white/90">Ingeniería de Sistemas</td>
<td class="px-6 py-4">
<div class="flex items-center gap-2 text-white/90">
<span class="material-symbols-outlined text-sm text-white/70">account_balance</span>
                                        Depósito Bancario
                                    </div>
</td>
<td class="px-6 py-4 font-medium text-white">Bs. 350</td>
<td class="px-6 py-4">
<span class="inline-flex items-center bg-amber-400/20 border border-amber-400/40 text-amber-300 px-3 py-1 rounded-full text-xs font-medium backdrop-blur-md">
<span class="w-1.5 h-1.5 rounded-full bg-amber-400 mr-1.5 shadow-[0_0_5px_rgba(251,191,36,0.8)]"></span>
                                        Pendiente
                                    </span>
</td>
<td class="px-6 py-4 text-right">
<button class="bg-blue-500/20 hover:bg-blue-500/40 border border-blue-400/50 text-blue-100 rounded-xl px-4 py-2 transition-all backdrop-blur-lg shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                                        Validar
                                    </button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination Footer -->
<div class="pt-5 mt-2 border-t border-white/10 flex items-center justify-between">
<span class="text-xs text-white/60">Mostrando 1 a 4 de 14 resultados</span>
<div class="flex items-center gap-2">
<button class="px-3 py-1.5 border border-white/10 rounded-lg text-white/70 hover:bg-white/10 disabled:opacity-50 transition-colors backdrop-blur-md" disabled="">Anterior</button>
<button class="px-3 py-1.5 bg-white/20 text-white rounded-lg border border-white/20 backdrop-blur-md shadow-sm">1</button>
<button class="px-3 py-1.5 border border-white/10 rounded-lg text-white/70 hover:bg-white/10 transition-colors backdrop-blur-md">2</button>
<button class="px-3 py-1.5 border border-white/10 rounded-lg text-white/70 hover:bg-white/10 transition-colors backdrop-blur-md">3</button>
<button class="px-3 py-1.5 border border-white/10 rounded-lg text-white/70 hover:bg-white/10 transition-colors backdrop-blur-md">Siguiente</button>
</div>
</div>
</div>
</main>
<div class="fixed inset-0 bg-[#0f172a]/80 backdrop-blur-md z-40 flex items-center justify-center p-4">
<div class="w-full max-w-5xl bg-white/10 backdrop-blur-3xl border border-white/20 rounded-3xl shadow-[0_8px_32px_rgba(0,0,0,0.6)] p-8 relative z-50 flex flex-col gap-6">
<!-- Modal Header -->
<div class="flex justify-between items-center">
<h2 class="text-2xl font-bold text-white">Revisión de Postulante</h2>
<button class="p-2 text-white/70 hover:bg-white/10 rounded-xl transition-colors backdrop-blur-md">
<span class="material-symbols-outlined">close</span>
</button>
</div>
<!-- Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
<!-- Left Column: Applicant Data -->
<div class="bg-white/5 border border-white/10 rounded-2xl p-6 flex flex-col gap-4">
<div>
<p class="text-xs font-semibold text-white uppercase tracking-wider mb-1">Nombre Completo</p>
<p class="text-lg text-white/70">Juan Manuel Perez</p>
</div>
<div>
<p class="text-xs font-semibold text-white uppercase tracking-wider mb-1">Cédula de Identidad</p>
<p class="text-lg text-white/70">8742910</p>
</div>
<div>
<p class="text-xs font-semibold text-white uppercase tracking-wider mb-1">Correo Electrónico</p>
<p class="text-lg text-white/70">j.perez@example.com</p>
</div>
<div>
<p class="text-xs font-semibold text-white uppercase tracking-wider mb-1">Carrera (1ra Opción)</p>
<p class="text-lg text-white/70">Ingeniería de Sistemas</p>
</div>
<div>
<p class="text-xs font-semibold text-white uppercase tracking-wider mb-1">Monto Declarado</p>
<p class="text-lg text-white/70">Bs. 350</p>
</div>
</div>
<!-- Right Column: Uploaded Documents -->
<div class="bg-white/5 border border-white/10 rounded-2xl p-6 flex flex-col gap-4">
<div>
<p class="text-xs font-semibold text-white uppercase tracking-wider mb-2">Documentos Cargados</p>
<div class="flex flex-col gap-4">
<div class="w-full h-40 bg-white/10 border border-white/20 rounded-xl flex flex-col items-center justify-center text-white/50 backdrop-blur-sm cursor-pointer hover:bg-white/15 transition-colors">
<span class="material-symbols-outlined text-3xl mb-2">badge</span>
<span class="text-sm font-medium">Foto de Cédula de Identidad</span>
</div>
<div class="w-full h-40 bg-white/10 border border-white/20 rounded-xl flex flex-col items-center justify-center text-white/50 backdrop-blur-sm cursor-pointer hover:bg-white/15 transition-colors">
<span class="material-symbols-outlined text-3xl mb-2">receipt_long</span>
<span class="text-sm font-medium">Comprobante de Pago / Voucher</span>
</div>
</div>
</div>
</div>
</div>
<!-- Bottom Action Bar -->
<div class="flex justify-end gap-4 mt-4 pt-4 border-t border-white/10">
<button class="bg-red-500/20 hover:bg-red-500/40 border border-red-400/50 text-red-100 font-semibold rounded-xl px-6 py-3 transition-all backdrop-blur-md">
                Rechazar
            </button>
<button class="bg-emerald-500/20 hover:bg-emerald-500/40 border border-emerald-400/50 text-emerald-100 font-semibold rounded-xl px-6 py-3 transition-all backdrop-blur-md">
                Aprobar Pago
            </button>
</div>
</div>
</div></body></html>