<!DOCTYPE html><html class="light" lang="es"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>CUP Admission - Planificación de Grupos</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&amp;family=Source+Sans+3:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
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
<body class="flex flex-col lg:flex-row min-h-screen w-full lg:h-screen lg:overflow-hidden bg-cover bg-center" style="background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuDMra4eYJXoYBGT7Hkk_QMiMjcsktnwz1oIPKn9mL1Ry84hQMdI4qfngfLJwuxaIwQhk0G-EPAqj0lm4FngP9wIviCoqxJvR_QAbWt5HVtivtai8fjnuWMOC6Bu73QtCuLRMaNyzIAt5mRL3x2yqU4qjNCEq99i_jrVgi-XYJKQYH0auhxNOPuzlFarK_csUAdrsPK18OIZchhnknmwv4dAoSkbBqd1OH7rJL_xpSJ3Gh4ai2CmCqIBNX76b6VeGHJO2g5WCZv0jGt5&quot;);">
<div class="absolute inset-0 bg-gradient-to-br from-[#0f172a]/60 to-[#1d3557]/80 z-0"></div>
<!-- Mobile Header -->
<div class="lg:hidden w-full flex items-center gap-4 p-4 bg-white/5 backdrop-blur-md relative z-20 border-b border-white/10">
    <button onclick="toggleSidebar()" class="text-white p-2 hover:bg-white/10 rounded-lg transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
    </button>
    <div class="flex items-center gap-2">
        <img alt="CUP FICCT Admin Logo" class="w-8 h-8 object-contain bg-white/20 backdrop-blur-md rounded-xl p-1 shadow-sm" src="{{ asset('assets/images/img_73fc17a307.png') }}">
        <h1 class="text-md font-bold text-white">CUP - FICCT</h1>
    </div>
</div>
<!-- SideNavBar -->
<nav id="mobile-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 h-screen flex flex-col justify-between p-5 text-white flex-shrink-0 bg-[#0f172a]/95 lg:bg-white/5 backdrop-blur-2xl border-r border-white/10 shadow-2xl transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static">
<div>
<!-- Brand Header -->
<div class="flex items-center justify-between mb-8">
<div class="flex items-center gap-3">
<img alt="CUP FICCT Admin Logo" class="w-10 h-10 object-contain bg-white/20 backdrop-blur-md rounded-xl p-1 shadow-sm" src="{{ asset('assets/images/img_73fc17a307.png') }}">
<div>
<h1 class="text-lg font-bold">CUP - FICCT</h1>
<p class="text-xs text-white/70">FICCT Admin Portal</p>
</div>
</div>
<button onclick="toggleSidebar()" class="lg:hidden text-white/70 hover:text-white p-1 rounded-md hover:bg-white/10 transition-colors">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
</button>
</div>
<!-- Navigation Links -->
<div class="flex flex-col gap-2 mt-6">
<a class="flex items-center gap-3 {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white rounded-xl px-4 py-3 duration-150 ease-in-out backdrop-blur-md shadow-sm border border-white/10' : 'text-white/70 hover:text-white px-4 py-3 transition-colors hover:bg-white/10 rounded-xl' }}" href="{{ route('admin.dashboard') }}">
<span class="material-symbols-outlined" data-icon="dashboard" data-weight="fill" style="font-variation-settings: 'FILL' 1;">dashboard</span>
<span class="text-sm font-semibold">Bandeja de Validación</span>
</a>
<a class="flex items-center gap-3 {{ request()->routeIs('admin.aprobados') ? 'bg-white/20 text-white rounded-xl px-4 py-3 duration-150 ease-in-out backdrop-blur-md shadow-sm border border-white/10' : 'text-white/70 hover:text-white px-4 py-3 transition-colors hover:bg-white/10 rounded-xl' }}" href="{{ route('admin.aprobados') }}">
<span class="material-symbols-outlined" data-icon="how_to_reg">how_to_reg</span>
<span class="text-sm font-semibold">Postulantes Aprobados</span>
</a>
<a class="flex items-center gap-3 {{ request()->routeIs('admin.rechazados') ? 'bg-white/20 text-white rounded-xl px-4 py-3 duration-150 ease-in-out backdrop-blur-md shadow-sm border border-white/10' : 'text-white/70 hover:text-white px-4 py-3 transition-colors hover:bg-white/10 rounded-xl' }}" href="{{ route('admin.rechazados') }}">
<span class="material-symbols-outlined" data-icon="school">school</span>
<span class="text-sm font-semibold">Solicitudes Rechazadas</span>
</a>
<a class="flex items-center gap-3 {{ request()->routeIs('admin.pagos') ? 'bg-white/20 text-white rounded-xl px-4 py-3 duration-150 ease-in-out backdrop-blur-md shadow-sm border border-white/10' : 'text-white/70 hover:text-white px-4 py-3 transition-colors hover:bg-white/10 rounded-xl' }}" href="{{ route('admin.pagos') }}">
<span class="material-symbols-outlined" data-icon="payments">payments</span>
<span class="text-sm font-semibold">Reportes de Pago</span>
</a>
<a class="flex items-center gap-3 {{ request()->routeIs('admin.usuarios.masivo') ? 'bg-white/20 text-white rounded-xl px-4 py-3 duration-150 ease-in-out backdrop-blur-md shadow-sm border border-white/10' : 'text-white/70 hover:text-white px-4 py-3 transition-colors hover:bg-white/10 rounded-xl' }}" href="{{ route('admin.usuarios.masivo') }}">
<span class="material-symbols-outlined" data-icon="group_add">group_add</span>
<span class="text-sm font-semibold">Carga Masiva (CU05)</span>
</a>
<a class="flex items-center gap-3 {{ request()->routeIs('admin.notas.index') ? 'bg-white/20 text-white rounded-xl px-4 py-3 duration-150 ease-in-out backdrop-blur-md shadow-sm border border-white/10' : 'text-white/70 hover:text-white px-4 py-3 transition-colors hover:bg-white/10 rounded-xl' }}" href="{{ route('admin.notas.index') }}">
<span class="material-symbols-outlined" data-icon="edit_note">edit_note</span>
<span class="text-sm font-semibold">Registro de Notas</span>
</a>
<a class="flex items-center gap-3 {{ request()->routeIs('admin.planificacion.index') ? 'bg-white/20 text-white rounded-xl px-4 py-3 duration-150 ease-in-out backdrop-blur-md shadow-sm border border-white/10' : 'text-white/70 hover:text-white px-4 py-3 transition-colors hover:bg-white/10 rounded-xl' }}" href="{{ route('admin.planificacion.index') }}">
<span class="material-symbols-outlined" data-icon="calendar_month">calendar_month</span>
<span class="text-sm font-semibold">Planificación de Grupos</span>
</a>
<a class="flex items-center gap-3 mt-4 border-t border-white/10 pt-4 {{ request()->routeIs('admin.settings') ? 'bg-white/20 text-white rounded-xl px-4 py-3 duration-150 ease-in-out backdrop-blur-md shadow-sm border border-white/10' : 'text-white/70 hover:text-white px-4 py-3 transition-colors hover:bg-white/10 rounded-xl' }}" href="{{ route('admin.settings') }}">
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
<main class="flex-1 w-full lg:w-[calc(100%-16rem)] min-h-screen lg:h-screen flex flex-col p-4 md:p-8 overflow-y-auto relative z-10">
@if(session('success'))
<div class="mb-4 p-4 rounded-xl bg-green-500/20 border border-green-500/50 text-green-100 backdrop-blur-md shadow-lg">
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="mb-4 p-4 rounded-xl bg-red-500/20 border border-red-500/50 text-red-100 backdrop-blur-md shadow-lg">
    {{ session('error') }}
</div>
@endif

<!-- Top Header + Magic Button -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 w-full mb-6">
<div class="flex items-center gap-4">
<h2 class="text-2xl font-bold text-white text-left">Planificación y Distribución Académica</h2>
</div>
<form action="{{ route('admin.planificacion.generar') }}" method="POST" class="m-0 p-0">
    @csrf
    <button type="submit" class="bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-bold px-6 py-3 rounded-2xl border border-white/20 shadow-lg backdrop-blur-md transition-all flex items-center gap-2">
        <span class="material-symbols-outlined">auto_awesome</span> Generar y Asignar Grupos
    </button>
</form>
</div>

<!-- Dashboard Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
<div class="bg-blue-500/10 backdrop-blur-2xl border border-blue-500/30 rounded-2xl p-4 text-blue-100 flex items-center justify-between">
<div>
<p class="text-xs font-semibold text-blue-200 uppercase tracking-wider">Admitidos</p>
<p class="text-3xl font-bold text-white mt-1">{{ $admitidosCount }}</p>
</div>
<div class="w-12 h-12 rounded-2xl bg-blue-500/20 border border-blue-400/30 flex items-center justify-center text-blue-200">
<span class="material-symbols-outlined text-2xl" data-icon="school">school</span>
</div>
</div>
<div class="bg-orange-500/10 backdrop-blur-2xl border border-orange-500/30 rounded-2xl p-4 text-orange-100 flex items-center justify-between">
<div>
<p class="text-xs font-semibold text-orange-200 uppercase tracking-wider">Límite x Grupo</p>
<p class="text-3xl font-bold text-white mt-1">{{ $limite }}</p>
</div>
<div class="w-12 h-12 rounded-2xl bg-orange-500/20 border border-orange-400/30 flex items-center justify-center text-orange-200">
<span class="material-symbols-outlined text-2xl" data-icon="groups">groups</span>
</div>
</div>
<div class="bg-emerald-500/10 backdrop-blur-2xl border border-emerald-500/30 rounded-2xl p-4 text-emerald-100 flex items-center justify-between">
<div>
<p class="text-xs font-semibold text-emerald-200 uppercase tracking-wider">Grupos Necesarios</p>
<p class="text-3xl font-bold text-white mt-1">{{ $gruposCalculados }}</p>
</div>
<div class="w-12 h-12 rounded-2xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-200">
<span class="material-symbols-outlined text-2xl" data-icon="calculate">calculate</span>
</div>
</div>
<div class="bg-purple-500/10 backdrop-blur-2xl border border-purple-500/30 rounded-2xl p-4 text-purple-100 flex items-center justify-between">
<div>
<p class="text-xs font-semibold text-purple-200 uppercase tracking-wider">Grupos Creados</p>
<p class="text-3xl font-bold text-white mt-1">{{ $grupos->count() }}</p>
</div>
<div class="w-12 h-12 rounded-2xl bg-purple-500/20 border border-purple-400/30 flex items-center justify-center text-purple-200">
<span class="material-symbols-outlined text-2xl" data-icon="dashboard">dashboard</span>
</div>
</div>
</div>

<!-- Main Table Card -->
<div class="w-full bg-white/5 backdrop-blur-3xl border border-white/10 rounded-3xl shadow-[0_8px_32px_rgba(0,0,0,0.3)] p-6 relative flex flex-col overflow-hidden">
<div class="pb-5 border-b border-white/10 flex justify-between items-center mb-4">
<h3 class="text-lg font-bold text-white">Grupos y Planificación</h3>
</div>
<div class="w-full pb-4 overflow-x-auto custom-scrollbar">
    <table class="w-full block md:table text-left border-collapse whitespace-nowrap">
        <thead class="hidden md:table-header-group">
            <tr class="border-b border-white/10 text-sm text-gray-400">
                <th class="py-3 px-4 font-medium">Grupo</th>
                <th class="py-3 px-4 font-medium">Gestión / Estado</th>
                <th class="py-3 px-4 font-medium">Alumnos Asignados</th>
                <th class="py-3 px-4 font-medium">Docentes por Materia</th>
                <th class="py-3 px-4 font-medium">Aulas y Horarios</th>
                <th class="py-3 px-4 font-medium text-right">Acciones</th>
            </tr>
        </thead>
        <tbody class="text-sm text-gray-200 block md:table-row-group">
            @foreach($grupos as $grupo)
            <tr class="block md:table-row border border-white/10 md:border-b border-white/5 mb-4 md:mb-0 rounded-xl md:rounded-none bg-white/5 md:bg-transparent p-4 md:p-0">
                <td class="block md:table-cell p-2 md:py-3 md:px-4 border-b border-white/5 md:border-none last:border-none">
                    <div class="flex justify-between md:block items-center">
                        <span class="md:hidden font-bold text-gray-400 text-xs uppercase">Grupo:</span>
                        <span class="text-white font-semibold">{{ $grupo->nombre }}</span>
                    </div>
                </td>
                <td class="block md:table-cell p-2 md:py-3 md:px-4 border-b border-white/5 md:border-none last:border-none">
                    <div class="flex justify-between md:block items-center">
                        <span class="md:hidden font-bold text-gray-400 text-xs uppercase">Gestión / Estado:</span>
                        <div class="flex flex-col gap-1 items-end md:items-start">
                            <span class="text-xs font-mono text-white/70">{{ $grupo->gestion }}</span>
                            <span class="text-[10px] w-max bg-blue-500/20 text-blue-300 px-2 py-0.5 rounded-full border border-blue-500/20">
                                {{ $grupo->asignadas_count }}/4 Materias
                            </span>
                        </div>
                    </div>
                </td>
                <td class="block md:table-cell p-2 md:py-3 md:px-4 border-b border-white/5 md:border-none last:border-none">
                    <div class="flex justify-between md:block items-center">
                        <span class="md:hidden font-bold text-gray-400 text-xs uppercase">Alumnos Asignados:</span>
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $grupo->alumnos_count > $limite ? 'bg-red-500/20 text-red-300 border border-red-500/30' : 'bg-green-500/20 text-green-300 border border-green-500/30' }}">
                            {{ $grupo->alumnos_count }} / {{ $limite }} Alumnos
                        </span>
                    </div>
                </td>
                
                <!-- Docentes por Materia Column -->
                <td class="block md:table-cell p-2 md:py-3 md:px-4 border-b border-white/5 md:border-none last:border-none min-w-[200px] md:min-w-[250px] whitespace-normal break-words text-wrap">
                    <div class="flex flex-col gap-1.5">
                        <span class="md:hidden font-bold text-gray-400 text-xs uppercase mb-1">Docentes por Materia:</span>
                        @foreach($materias as $materia)
                            <div class="flex items-start justify-between text-xs gap-3">
                                <span class="text-white/60 font-medium">{{ $materia->nombre }}:</span>
                                @if(isset($grupo->asignaciones[$materia->id]) && $grupo->asignaciones[$materia->id]->docente_nombre)
                                    <span class="text-blue-300 font-semibold bg-blue-500/10 px-2 py-1 h-auto leading-tight rounded border border-blue-500/20 whitespace-normal break-words text-wrap">{{ $grupo->asignaciones[$materia->id]->docente_nombre }}</span>
                                @else
                                    <span class="text-white/30 italic">No asignado</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </td>

                <!-- Aulas y Horarios Column -->
                <td class="block md:table-cell p-2 md:py-3 md:px-4 border-b border-white/5 md:border-none last:border-none min-w-[200px] md:min-w-[250px] whitespace-normal break-words text-wrap">
                    <div class="flex flex-col gap-1.5">
                        <span class="md:hidden font-bold text-gray-400 text-xs uppercase mb-1">Aulas y Horarios:</span>
                        @foreach($materias as $materia)
                            <div class="flex items-start justify-between text-xs gap-3">
                                <span class="text-white/60 font-medium">{{ $materia->nombre }}:</span>
                                @if(isset($grupo->asignaciones[$materia->id]) && $grupo->asignaciones[$materia->id]->aula_nombre)
                                    <span class="text-purple-300 font-semibold bg-purple-500/10 px-2 py-1 h-auto leading-tight rounded border border-purple-500/20 whitespace-normal break-words text-wrap" title="{{ $grupo->asignaciones[$materia->id]->dia }} ({{ $grupo->asignaciones[$materia->id]->hora_inicio }} - {{ $grupo->asignaciones[$materia->id]->hora_fin }})">
                                        {{ $grupo->asignaciones[$materia->id]->aula_nombre }} ({{ $grupo->asignaciones[$materia->id]->turno }})
                                    </span>
                                @else
                                    <span class="text-white/30 italic">No definido</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </td>

                <td class="block md:table-cell p-2 md:py-3 md:px-4 text-right">
                    <div class="flex flex-col md:block items-stretch md:items-end">
                        <span class="md:hidden font-bold text-gray-400 text-xs uppercase text-left mb-2">Acciones:</span>
                        <div class="flex flex-col xl:flex-row flex-wrap gap-2 justify-end w-full md:w-auto">
                            <button type="button" onclick="document.getElementById('modal-detalles-grupo-{{ $grupo->id }}').classList.remove('hidden')" class="w-full xl:w-auto bg-indigo-500/20 hover:bg-indigo-500/40 border border-indigo-500/50 text-indigo-200 px-3 py-1.5 rounded-lg backdrop-blur-md transition-all text-xs font-semibold flex items-center justify-center gap-1 text-center">
                                <span class="material-symbols-outlined text-xs">visibility</span> Detalles
                            </button>
                            <button type="button" onclick="document.getElementById('modal-docente-{{ $grupo->id }}').classList.remove('hidden')" class="w-full xl:w-auto bg-blue-500/20 hover:bg-blue-500/40 border border-blue-500/50 text-blue-200 px-3 py-1.5 rounded-lg backdrop-blur-md transition-all text-xs font-semibold flex items-center justify-center gap-1 text-center">
                                <span class="material-symbols-outlined text-xs">person_add</span> Docente
                            </button>
                            <button type="button" onclick="document.getElementById('modal-horario-{{ $grupo->id }}').classList.remove('hidden')" class="w-full xl:w-auto bg-purple-500/20 hover:bg-purple-500/40 border border-purple-500/50 text-purple-200 px-3 py-1.5 rounded-lg backdrop-blur-md transition-all text-xs font-semibold flex items-center justify-center gap-1 text-center">
                                <span class="material-symbols-outlined text-xs">schedule</span> Horario
                            </button>
                        </div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>

<!-- Modals Render Area (Outside Table Container to Avoid Clipping) -->
@foreach($grupos as $grupo)
            <!-- Modal Asignar Docente -->
            <div id="modal-docente-{{ $grupo->id }}" class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-[#0f111a]/80 backdrop-blur-md px-4">
                <div class="bg-[#1e212b]/95 border border-white/10 rounded-2xl w-full max-w-md shadow-2xl relative flex flex-col max-h-[90vh] overflow-y-auto custom-scrollbar">
                    <div class="flex-none flex justify-between items-center p-4 sm:p-6 border-b border-white/5">
                        <h3 class="text-lg font-bold text-white">Asignar Docente - {{ $grupo->nombre }}</h3>
                        <button type="button" onclick="document.getElementById('modal-docente-{{ $grupo->id }}').classList.add('hidden')" class="text-gray-400 hover:text-white p-2 bg-white/5 hover:bg-white/10 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <form action="{{ route('admin.planificacion.docente', $grupo->id) }}" method="POST" class="m-0 p-0 flex flex-col text-left">
                        @csrf
                        <div class="p-4 sm:p-6 space-y-4">
                            <!-- Materia Dropdown -->
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-semibold text-white/90">Seleccionar Materia</label>
                                <select required name="materia_id" class="bg-[#1e212b] border border-white/20 text-white rounded-xl px-4 py-2.5 w-full focus:outline-none focus:border-white/40 focus:ring-1 focus:ring-white/30 transition-all [&_option]:bg-[#1e212b]">
                                    <option value="" disabled selected>-- Seleccione una materia --</option>
                                    @foreach($materias as $materia)
                                        <option value="{{ $materia->id }}">{{ $materia->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Docente Dropdown -->
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-semibold text-white/90">Seleccionar Docente</label>
                                <select required name="docente_id" class="bg-[#1e212b] border border-white/20 text-white rounded-xl px-4 py-2.5 w-full focus:outline-none focus:border-white/40 focus:ring-1 focus:ring-white/30 transition-all [&_option]:bg-[#1e212b]">
                                    <option value="" disabled selected>-- Seleccione un docente --</option>
                                    @foreach($docentes as $docente)
                                        <option value="{{ $docente->id }}">{{ $docente->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="p-4 sm:p-6 border-t border-white/5 bg-black/20 flex flex-col sm:flex-row justify-end gap-3">
                            <button type="button" onclick="document.getElementById('modal-docente-{{ $grupo->id }}').classList.add('hidden')" class="w-full sm:w-auto bg-white/10 hover:bg-white/20 border border-white/20 text-white px-5 py-2 rounded-lg backdrop-blur-md transition-all text-sm font-medium">
                                Cancelar
                            </button>
                            <button type="submit" class="w-full sm:w-auto bg-blue-600/20 hover:bg-blue-600/40 border border-blue-500/50 text-blue-100 px-5 py-2 rounded-lg backdrop-blur-md transition-all text-sm font-medium">
                                Guardar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Asignar Horario -->
            <div id="modal-horario-{{ $grupo->id }}" class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-[#0f111a]/80 backdrop-blur-md px-4">
                <div class="bg-[#1e212b]/95 border border-white/10 rounded-2xl w-full max-w-md shadow-2xl relative flex flex-col max-h-[90vh] overflow-y-auto custom-scrollbar">
                    <div class="flex-none flex justify-between items-center p-4 sm:p-6 border-b border-white/5">
                        <h3 class="text-lg font-bold text-white">Definir Horario - {{ $grupo->nombre }}</h3>
                        <button type="button" onclick="document.getElementById('modal-horario-{{ $grupo->id }}').classList.add('hidden')" class="text-gray-400 hover:text-white p-2 bg-white/5 hover:bg-white/10 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <form action="{{ route('admin.planificacion.horario', $grupo->id) }}" method="POST" class="m-0 p-0 flex flex-col text-left">
                        @csrf
                        <div class="p-4 sm:p-6 space-y-4">
                            <!-- Materia Dropdown -->
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-semibold text-white/90">Seleccionar Materia</label>
                                <select required name="materia_id" class="bg-[#1e212b] border border-white/20 text-white rounded-xl px-4 py-2.5 w-full focus:outline-none focus:border-white/40 focus:ring-1 focus:ring-white/30 transition-all [&_option]:bg-[#1e212b]">
                                    <option value="" disabled selected>-- Seleccione una materia --</option>
                                    @foreach($materias as $materia)
                                        <option value="{{ $materia->id }}">{{ $materia->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Aula Dropdown -->
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-semibold text-white/90">Aula / Espacio</label>
                                <select required name="aula_id" class="bg-[#1e212b] border border-white/20 text-white rounded-xl px-4 py-2.5 w-full focus:outline-none focus:border-white/40 focus:ring-1 focus:ring-white/30 transition-all [&_option]:bg-[#1e212b]">
                                    <option value="" disabled selected>-- Seleccione un aula --</option>
                                    @foreach($aulas as $aula)
                                        <option value="{{ $aula->id }}">{{ $aula->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Horario Dropdown -->
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-semibold text-white/90">Horario / Turno</label>
                                <select required name="horario_id" class="bg-[#1e212b] border border-white/20 text-white rounded-xl px-4 py-2.5 w-full focus:outline-none focus:border-white/40 focus:ring-1 focus:ring-white/30 transition-all [&_option]:bg-[#1e212b]">
                                    <option value="" disabled selected>-- Seleccione un horario --</option>
                                    @foreach($horarios as $horario)
                                        <option value="{{ $horario->id }}">
                                            {{ $horario->hora_inicio }} - {{ $horario->hora_fin }} ({{ $horario->turno }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Dia Input -->
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-semibold text-white/90">Día(s)</label>
                                <input type="text" required name="dia" value="Lunes a Viernes" class="bg-white/5 border border-white/20 text-white rounded-xl px-4 py-2.5 w-full focus:outline-none focus:border-white/40 focus:ring-1 focus:ring-white/30 transition-all" placeholder="Ej. Lunes a Viernes">
                            </div>
                        </div>
                        <div class="p-4 sm:p-6 border-t border-white/5 bg-black/20 flex flex-col sm:flex-row justify-end gap-3">
                            <button type="button" onclick="document.getElementById('modal-horario-{{ $grupo->id }}').classList.add('hidden')" class="w-full sm:w-auto bg-white/10 hover:bg-white/20 border border-white/20 text-white px-5 py-2 rounded-lg backdrop-blur-md transition-all text-sm font-medium">
                                Cancelar
                            </button>
                            <button type="submit" class="w-full sm:w-auto bg-blue-600/20 hover:bg-blue-600/40 border border-blue-500/50 text-blue-100 px-5 py-2 rounded-lg backdrop-blur-md transition-all text-sm font-medium">
                                Guardar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Detalles Grupo -->
            <div id="modal-detalles-grupo-{{ $grupo->id }}" class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-[#0f111a]/80 backdrop-blur-md px-4">
                <div class="bg-[#1e212b]/95 border border-white/10 rounded-2xl w-full max-w-lg shadow-2xl relative flex flex-col max-h-[85vh] overflow-hidden">
                    <div class="flex-none flex justify-between items-center p-4 sm:p-6 border-b border-white/5">
                        <div>
                            <h3 class="text-lg font-bold text-white">Estudiantes Asignados - {{ $grupo->nombre }}</h3>
                            <p class="text-xs text-white/60">Total: {{ $grupo->alumnos_count }} Alumnos</p>
                        </div>
                        <button type="button" onclick="document.getElementById('modal-detalles-grupo-{{ $grupo->id }}').classList.add('hidden')" class="text-gray-400 hover:text-white p-2 bg-white/5 hover:bg-white/10 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    
                    <div class="p-4 sm:p-6 overflow-y-auto custom-scrollbar flex-1 space-y-3">
                        @if(count($grupo->postulantes) > 0)
                            <div class="divide-y divide-white/5 bg-white/5 rounded-xl border border-white/10 overflow-hidden">
                                @foreach($grupo->postulantes as $index => $postulante)
                                    <div class="flex items-center justify-between p-3 hover:bg-white/5 transition-colors">
                                        <div class="flex items-center gap-3">
                                            <span class="w-6 h-6 rounded-full bg-white/10 text-white/80 flex items-center justify-center text-[10px] font-bold border border-white/10">
                                                {{ $index + 1 }}
                                            </span>
                                            <div class="text-left">
                                                <p class="text-sm font-semibold text-white">{{ $postulante->nombres }} {{ $postulante->apellidos }}</p>
                                                <p class="text-xs text-white/50">{{ $postulante->correo }}</p>
                                            </div>
                                        </div>
                                        <span class="text-xs font-mono text-indigo-300 bg-indigo-500/10 px-2 py-1 rounded border border-indigo-500/20">
                                            CI: {{ $postulante->ci }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-white/40">
                                <span class="material-symbols-outlined text-4xl mb-2">person_off</span>
                                <p class="text-sm">No hay alumnos asignados a este grupo.</p>
                            </div>
                        @endif
                    </div>
                    
                    <div class="p-4 sm:p-6 border-t border-white/5 bg-black/20 flex justify-end">
                        <button type="button" onclick="document.getElementById('modal-detalles-grupo-{{ $grupo->id }}').classList.add('hidden')" class="w-full sm:w-auto bg-white/10 hover:bg-white/20 border border-white/20 text-white px-5 py-2 rounded-lg backdrop-blur-md transition-all text-sm font-medium">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
@endforeach
</main>

<script>function toggleSidebar() { document.getElementById('mobile-sidebar').classList.toggle('-translate-x-full'); }</script>
</body></html>
