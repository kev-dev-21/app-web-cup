<!DOCTYPE html>
<html class="light" lang="es">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>CUP Admission - Validation Queue</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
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
<body class="min-h-screen bg-gray-50 text-gray-900">
<!-- Mobile Header -->
<div class="lg:hidden sticky top-0 z-40 w-full border-b border-gray-200 bg-white">
    <div class="flex items-center gap-3 px-4 py-3">
        <button onclick="toggleSidebar()" class="rounded-lg border border-gray-200 p-2 text-gray-600 hover:text-gray-900 hover:border-gray-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
        <div class="flex items-center gap-2">
            <img alt="CUP FICCT Admin Logo" class="w-8 h-8 object-contain rounded-lg border border-gray-200 bg-white" src="{{ asset('assets/images/img_73fc17a307.png') }}">
            <h1 class="text-base font-semibold text-gray-900">CUP - FICCT</h1>
        </div>
    </div>
</div>

<div class="flex min-h-screen w-full">
    <!-- SideNavBar -->
    <nav id="mobile-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 transform -translate-x-full border-r border-gray-200 bg-white transition-transform duration-300 ease-in-out lg:static lg:translate-x-0">
        <div class="flex h-full flex-col justify-between p-5">
            <div>
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-3">
                        <img alt="CUP FICCT Admin Logo" class="w-10 h-10 object-contain rounded-xl border border-gray-200 bg-white" src="{{ asset('assets/images/img_73fc17a307.png') }}">
                        <div>
                            <h1 class="text-lg font-semibold text-gray-900">CUP - FICCT</h1>
                            <p class="text-xs text-gray-500">FICCT Admin Portal</p>
                        </div>
                    </div>
                    <button onclick="toggleSidebar()" class="lg:hidden rounded-lg border border-gray-200 p-1 text-gray-500 hover:text-gray-900">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="flex flex-col gap-2">
                    <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.dashboard') }}">
                        <span class="material-symbols-outlined" data-icon="dashboard" data-weight="fill" style="font-variation-settings: 'FILL' 1;">dashboard</span>
                        <span>Bandeja de Validación</span>
                    </a>
                    <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.aprobados') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.aprobados') }}">
                        <span class="material-symbols-outlined" data-icon="how_to_reg">how_to_reg</span>
                        <span>Postulantes Aprobados</span>
                    </a>
                    <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.rechazados') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.rechazados') }}">
                        <span class="material-symbols-outlined" data-icon="school">school</span>
                        <span>Solicitudes Rechazadas</span>
                    </a>
                    <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.pagos') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.pagos') }}">
                        <span class="material-symbols-outlined" data-icon="payments">payments</span>
                        <span>Reportes de Pago</span>
                    </a>
                    <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.usuarios.masivo') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.usuarios.masivo') }}">
                        <span class="material-symbols-outlined" data-icon="group_add">group_add</span>
                        <span>Carga Masiva (CU05)</span>
                    </a>
                    <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.notas.index') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.notas.index') }}">
                        <span class="material-symbols-outlined" data-icon="edit_note">edit_note</span>
                        <span>Registro de Notas</span>
                    </a>
                    <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.planificacion.index') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.planificacion.index') }}">
                        <span class="material-symbols-outlined" data-icon="calendar_month">calendar_month</span>
                        <span>Planificación de Grupos</span>
                    </a>
                    <a class="mt-3 flex items-center gap-3 rounded-lg border-t border-gray-200 px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.settings') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.settings') }}">
                        <span class="material-symbols-outlined" data-icon="settings">settings</span>
                        <span>Settings</span>
                    </a>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-200 bg-gray-50 text-gray-600">
                            <span class="material-symbols-outlined text-sm">account_circle</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Cajero Central</p>
                            <p class="text-[10px] text-gray-500">Administrator</p>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                        @csrf
                        <button type="submit" class="rounded-lg border border-gray-200 p-1 text-gray-500 hover:text-gray-900">
                            <span class="material-symbols-outlined text-xl" data-icon="logout">logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Workspace -->
    <main class="flex-1 px-4 py-6 md:px-8">
        @if(session('success'))
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700">
            {{ session('success') }}
        </div>
        @endif

        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-3">
                <h2 class="text-2xl font-semibold text-gray-900">Bandeja de Validación de Pagos</h2>
                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">{{ $pendientes }} Pendientes</span>
            </div>
            <form action="{{ route('admin.dashboard') }}" method="GET" class="relative w-full md:w-80">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-lg">search</span>
                <input name="search" value="{{ request('search') }}" class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 pl-10 text-sm text-gray-900 placeholder-gray-400 focus:border-gray-300 focus:outline-none focus:ring-1 focus:ring-gray-200" placeholder="Buscar por CI o Nombre..." type="text">
            </form>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="rounded-xl border border-gray-200 bg-white p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Hoy</p>
                <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $totalHoy }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Pendientes</p>
                <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $pendientes }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Procesados</p>
                <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $procesados }}</p>
            </div>
        </div>

        <div class="mt-6 rounded-xl border border-gray-200 bg-white">
            <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                <h3 class="text-lg font-semibold text-gray-900">Cola de Validación</h3>
                <div class="flex items-center gap-2">
                    <button class="rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-600 hover:text-gray-900" title="Filtrar">Filtrar</button>
                    <button class="rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-600 hover:text-gray-900" title="Actualizar">Actualizar</button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-500">
                        <tr>
                            <th class="px-6 py-3">Postulante</th>
                            <th class="px-6 py-3">CI</th>
                            <th class="px-6 py-3">Correo</th>
                            <th class="px-6 py-3">Carrera</th>
                            <th class="px-6 py-3">Estado</th>
                            <th class="px-6 py-3 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($preinscripciones as $registro)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $registro->nombres }} {{ $registro->apellidos }}</div>
                            </td>
                            <td class="px-6 py-4 text-gray-700">{{ $registro->ci }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $registro->correo }}</td>
                            <td class="px-6 py-4">
                                <div class="text-gray-900 font-medium">{{ $registro->carrera_1 }}</div>
                                @if($registro->carrera_2)
                                    <div class="text-xs text-gray-500">2da: {{ $registro->carrera_2 }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($registro->estado == 'En proceso')
                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">En proceso</span>
                                @elseif($registro->estado == 'Habilitado')
                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">Habilitado</span>
                                @elseif($registro->estado == 'Rechazado')
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Rechazado</span>
                                @elseif($registro->estado == 'Aprobado')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Aprobado</span>
                                @elseif($registro->estado == 'Reprobado')
                                    <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">Reprobado</span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">{{ $registro->estado }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button type="button" onclick="document.getElementById('modal-revision-{{ $registro->id }}').classList.remove('hidden')" class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-sm font-semibold text-blue-700 hover:bg-blue-100">
                                    Validar
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="flex flex-col items-center justify-between gap-3 border-t border-gray-200 px-6 py-4 sm:flex-row">
                <span class="text-xs text-gray-500">
                    Mostrando {{ $preinscripciones->firstItem() ?? 0 }} a {{ $preinscripciones->lastItem() ?? 0 }} de {{ $preinscripciones->total() }} resultados
                </span>
                @if ($preinscripciones->hasPages())
                    <div class="flex items-center gap-2 text-sm">
                        @if ($preinscripciones->onFirstPage())
                            <button class="rounded-lg border border-gray-200 px-3 py-1.5 text-gray-400" disabled>Anterior</button>
                        @else
                            <a href="{{ $preinscripciones->previousPageUrl() }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-gray-600 hover:text-gray-900">Anterior</a>
                        @endif

                        @foreach ($preinscripciones->getUrlRange(max(1, $preinscripciones->currentPage() - 2), min($preinscripciones->lastPage(), $preinscripciones->currentPage() + 2)) as $page => $url)
                            @if ($page == $preinscripciones->currentPage())
                                <button class="rounded-lg border border-gray-300 bg-gray-100 px-3 py-1.5 text-gray-900 font-semibold">{{ $page }}</button>
                            @else
                                <a href="{{ $url }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-gray-600 hover:text-gray-900">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($preinscripciones->hasMorePages())
                            <a href="{{ $preinscripciones->nextPageUrl() }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-gray-600 hover:text-gray-900">Siguiente</a>
                        @else
                            <button class="rounded-lg border border-gray-200 px-3 py-1.5 text-gray-400" disabled>Siguiente</button>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </main>
</div>

@foreach($preinscripciones as $registro)
<div id="modal-revision-{{ $registro->id }}" class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-4xl overflow-hidden rounded-2xl bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-gray-200 p-4 sm:p-6">
            <h3 class="text-lg font-semibold text-gray-900">Revisión de Postulante</h3>
            <button type="button" onclick="document.getElementById('modal-revision-{{ $registro->id }}').classList.add('hidden')" class="rounded-lg border border-gray-200 p-2 text-gray-500 hover:text-gray-900">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="max-h-[70vh] overflow-y-auto p-4 sm:p-6">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <div class="space-y-4 rounded-xl border border-gray-200 bg-gray-50 p-4 sm:p-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Nombre Completo</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $registro->nombres }} {{ $registro->apellidos }}</p>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Cédula de Identidad</p>
                            <p class="mt-1 text-sm text-gray-900">{{ $registro->ci }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Monto Declarado</p>
                            <p class="mt-1 text-sm font-semibold text-emerald-600">Bs. 350</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Correo Electrónico</p>
                        <p class="mt-1 text-sm text-gray-900 break-all">{{ $registro->correo }}</p>
                    </div>
                </div>

                <div class="space-y-4 text-left">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Documentos Cargados</p>
                    <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 h-28 sm:h-32 flex flex-col items-center justify-center text-gray-500 p-4 text-center">
                        <svg class="w-8 h-8 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4-4m-4 4l-4-4"></path></svg>
                        <span class="text-xs sm:text-sm">Foto de Cédula de Identidad</span>
                    </div>
                    <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 h-28 sm:h-32 flex flex-col items-center justify-center text-gray-500 p-4 text-center">
                        <svg class="w-8 h-8 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="text-xs sm:text-sm">Comprobante de Pago</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end border-t border-gray-200 p-4 sm:p-6">
            <button type="button" onclick="document.getElementById('modal-revision-{{ $registro->id }}').classList.add('hidden')" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:text-gray-900">
                Cerrar Detalles
            </button>
        </div>
    </div>
</div>
@endforeach

<script>function toggleSidebar() { document.getElementById('mobile-sidebar').classList.toggle('-translate-x-full'); }</script>
</body>
</html>
