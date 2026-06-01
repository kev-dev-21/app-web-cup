<!DOCTYPE html><html class="light" lang="es"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>CUP Admission - Carga Masiva</title>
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

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 w-full mb-6">
<div class="flex items-center gap-4">
<h2 class="text-2xl font-bold text-white text-left">Carga Masiva de Postulantes</h2>
<span class="bg-blue-400/20 text-blue-300 text-xs font-medium px-3 py-1 rounded-full shadow-sm border border-blue-400/40 backdrop-blur-md">Dynamic Template</span>
</div>
</div>

<!-- Main Table Card -->
<div class="w-full bg-white/5 backdrop-blur-3xl border border-white/10 rounded-3xl shadow-[0_8px_32px_rgba(0,0,0,0.3)] p-6 relative flex flex-col overflow-hidden">
<div class="pb-5 border-b border-white/10 flex justify-between items-center mb-4">
<h3 class="text-lg font-bold text-white">Lote de Registros</h3>
<button type="button" onclick="addRow()" class="bg-white/10 hover:bg-white/20 border border-white/20 text-white px-4 py-2 rounded-xl backdrop-blur-md transition-all text-sm font-semibold flex items-center gap-2">
    <span class="material-symbols-outlined text-sm">add</span> Añadir Fila
</button>
</div>

<form action="{{ route('admin.usuarios.masivo.store') }}" method="POST">
    @csrf
    <div class="w-full pb-4">
        <table class="w-full block md:table text-left border-collapse whitespace-nowrap">
            <thead class="hidden md:table-header-group">
                <tr class="border-b border-white/10 text-sm text-gray-400">
                    <th class="py-3 px-4 font-medium">Nombres</th>
                    <th class="py-3 px-4 font-medium">Apellidos</th>
                    <th class="py-3 px-4 font-medium">CI</th>
                    <th class="py-3 px-4 font-medium">Correo Electrónico</th>
                    <th class="py-3 px-4 font-medium text-right">Acción</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-200 block md:table-row-group" id="lote-inputs">
                <tr class="block md:table-row border border-white/10 md:border-b border-white/5 mb-4 md:mb-0 rounded-xl md:rounded-none bg-white/5 md:bg-transparent p-4 md:p-0">
                    <td class="block md:table-cell p-2 md:py-3 md:px-4 border-b border-white/5 md:border-none last:border-none">
                        <div class="flex flex-col md:block items-stretch">
                            <span class="md:hidden font-bold text-gray-400 text-xs uppercase mb-1">Nombres:</span>
                            <input type="text" name="postulantes[0][nombres]" required class="bg-white/5 border border-white/20 text-white rounded-xl px-4 py-2 w-full focus:outline-none focus:border-white/40 focus:ring-1 focus:ring-white/30 transition-all placeholder-white/30" placeholder="Juan">
                        </div>
                    </td>
                    <td class="block md:table-cell p-2 md:py-3 md:px-4 border-b border-white/5 md:border-none last:border-none">
                        <div class="flex flex-col md:block items-stretch">
                            <span class="md:hidden font-bold text-gray-400 text-xs uppercase mb-1">Apellidos:</span>
                            <input type="text" name="postulantes[0][apellidos]" required class="bg-white/5 border border-white/20 text-white rounded-xl px-4 py-2 w-full focus:outline-none focus:border-white/40 focus:ring-1 focus:ring-white/30 transition-all placeholder-white/30" placeholder="Pérez">
                        </div>
                    </td>
                    <td class="block md:table-cell p-2 md:py-3 md:px-4 border-b border-white/5 md:border-none last:border-none">
                        <div class="flex flex-col md:block items-stretch">
                            <span class="md:hidden font-bold text-gray-400 text-xs uppercase mb-1">CI:</span>
                            <input type="text" name="postulantes[0][ci]" required class="bg-white/5 border border-white/20 text-white rounded-xl px-4 py-2 w-full focus:outline-none focus:border-white/40 focus:ring-1 focus:ring-white/30 transition-all placeholder-white/30" placeholder="1234567">
                        </div>
                    </td>
                    <td class="block md:table-cell p-2 md:py-3 md:px-4 border-b border-white/5 md:border-none last:border-none">
                        <div class="flex flex-col md:block items-stretch">
                            <span class="md:hidden font-bold text-gray-400 text-xs uppercase mb-1">Correo Electrónico:</span>
                            <input type="email" name="postulantes[0][correo]" required class="bg-white/5 border border-white/20 text-white rounded-xl px-4 py-2 w-full focus:outline-none focus:border-white/40 focus:ring-1 focus:ring-white/30 transition-all placeholder-white/30" placeholder="juan@uagrm.edu.bo">
                        </div>
                    </td>
                    <td class="block md:table-cell p-2 md:py-3 md:px-4 text-right">
                        <div class="flex flex-col md:block items-stretch md:items-end">
                            <span class="md:hidden font-bold text-gray-400 text-xs uppercase text-left mb-2">Acción:</span>
                            <button type="button" onclick="if(document.querySelectorAll('#lote-inputs tr').length > 1) this.closest('tr').remove()" class="w-full md:w-auto text-red-400 hover:text-red-200 transition-colors p-2 bg-red-500/10 hover:bg-red-500/25 rounded-lg border border-red-500/30 flex items-center justify-center">
                                <span class="material-symbols-outlined text-sm">delete</span>
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="flex justify-end pt-4 border-t border-white/10">
        <button type="submit" class="bg-blue-600/20 hover:bg-blue-600/40 border border-blue-500/50 text-blue-100 px-6 py-2.5 rounded-xl font-semibold backdrop-blur-md transition-all flex items-center gap-2">
            <span class="material-symbols-outlined text-lg">save</span> Guardar Lote
        </button>
    </div>
</form>
</div>
</main>

<script>
function toggleSidebar() { document.getElementById('mobile-sidebar').classList.toggle('-translate-x-full'); }

let rowIndex = 1;
function addRow() {
    const tbody = document.getElementById('lote-inputs');
    const tr = document.createElement('tr');
    tr.className = "block md:table-row border border-white/10 md:border-b border-white/5 mb-4 md:mb-0 rounded-xl md:rounded-none bg-white/5 md:bg-transparent p-4 md:p-0";
    tr.innerHTML = `
        <td class="block md:table-cell p-2 md:py-3 md:px-4 border-b border-white/5 md:border-none last:border-none">
            <div class="flex flex-col md:block items-stretch">
                <span class="md:hidden font-bold text-gray-400 text-xs uppercase mb-1">Nombres:</span>
                <input type="text" name="postulantes[${rowIndex}][nombres]" required class="bg-white/5 border border-white/20 text-white rounded-xl px-4 py-2 w-full focus:outline-none focus:border-white/40 focus:ring-1 focus:ring-white/30 transition-all placeholder-white/30" placeholder="Nombres">
            </div>
        </td>
        <td class="block md:table-cell p-2 md:py-3 md:px-4 border-b border-white/5 md:border-none last:border-none">
            <div class="flex flex-col md:block items-stretch">
                <span class="md:hidden font-bold text-gray-400 text-xs uppercase mb-1">Apellidos:</span>
                <input type="text" name="postulantes[${rowIndex}][apellidos]" required class="bg-white/5 border border-white/20 text-white rounded-xl px-4 py-2 w-full focus:outline-none focus:border-white/40 focus:ring-1 focus:ring-white/30 transition-all placeholder-white/30" placeholder="Apellidos">
            </div>
        </td>
        <td class="block md:table-cell p-2 md:py-3 md:px-4 border-b border-white/5 md:border-none last:border-none">
            <div class="flex flex-col md:block items-stretch">
                <span class="md:hidden font-bold text-gray-400 text-xs uppercase mb-1">CI:</span>
                <input type="text" name="postulantes[${rowIndex}][ci]" required class="bg-white/5 border border-white/20 text-white rounded-xl px-4 py-2 w-full focus:outline-none focus:border-white/40 focus:ring-1 focus:ring-white/30 transition-all placeholder-white/30" placeholder="CI">
            </div>
        </td>
        <td class="block md:table-cell p-2 md:py-3 md:px-4 border-b border-white/5 md:border-none last:border-none">
            <div class="flex flex-col md:block items-stretch">
                <span class="md:hidden font-bold text-gray-400 text-xs uppercase mb-1">Correo Electrónico:</span>
                <input type="email" name="postulantes[${rowIndex}][correo]" required class="bg-white/5 border border-white/20 text-white rounded-xl px-4 py-2 w-full focus:outline-none focus:border-white/40 focus:ring-1 focus:ring-white/30 transition-all placeholder-white/30" placeholder="Correo">
            </div>
        </td>
        <td class="block md:table-cell p-2 md:py-3 md:px-4 text-right">
            <div class="flex flex-col md:block items-stretch md:items-end">
                <span class="md:hidden font-bold text-gray-400 text-xs uppercase text-left mb-2">Acción:</span>
                <button type="button" onclick="this.closest('tr').remove()" class="w-full md:w-auto text-red-400 hover:text-red-200 transition-colors p-2 bg-red-500/10 hover:bg-red-500/25 rounded-lg border border-red-500/30 flex items-center justify-center">
                    <span class="material-symbols-outlined text-sm">delete</span>
                </button>
            </div>
        </td>
    `;
    tbody.appendChild(tr);
    rowIndex++;
}
</script>
</body></html>
