<!DOCTYPE html>
<html class="light" lang="es">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>CUP Admission - Rechazados</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>body { font-family: 'Source Sans 3', sans-serif; } h1,h2,h3,h4,h5,h6 { font-family: 'Sora', sans-serif; letter-spacing: -0.01em; }</style>
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
<div class="lg:hidden sticky top-0 z-40 w-full border-b border-gray-200 bg-white">
    <div class="flex items-center gap-3 px-4 py-3">
        <button onclick="toggleSidebar()" class="rounded-lg border border-gray-200 p-2 text-gray-600 hover:text-gray-900"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg></button>
        <img alt="Logo" class="w-8 h-8 object-contain rounded-lg border border-gray-200 bg-white" src="{{ asset('assets/images/img_73fc17a307.png') }}">
        <h1 class="text-base font-semibold text-gray-900">CUP - FICCT</h1>
    </div>
</div>
<div class="flex min-h-screen w-full">
<nav id="mobile-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 transform -translate-x-full border-r border-gray-200 bg-white transition-transform duration-300 ease-in-out lg:static lg:translate-x-0">
    <div class="flex h-full flex-col justify-between p-5">
        <div>
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-3">
                    <img alt="Logo" class="w-10 h-10 object-contain rounded-xl border border-gray-200 bg-white" src="{{ asset('assets/images/img_73fc17a307.png') }}">
                    <div><h1 class="text-lg font-semibold text-gray-900">CUP - FICCT</h1><p class="text-xs text-gray-500">FICCT Admin Portal</p></div>
                </div>
                <button onclick="toggleSidebar()" class="lg:hidden rounded-lg border border-gray-200 p-1 text-gray-500 hover:text-gray-900"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <div class="flex flex-col gap-2">
                <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.dashboard') }}"><span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1">dashboard</span><span>Bandeja de Validación</span></a>
                <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.aprobados') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.aprobados') }}"><span class="material-symbols-outlined">how_to_reg</span><span>Postulantes Aprobados</span></a>
                <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.rechazados') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.rechazados') }}"><span class="material-symbols-outlined">school</span><span>Solicitudes Rechazadas</span></a>
                <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.pagos') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.pagos') }}"><span class="material-symbols-outlined">payments</span><span>Reportes de Pago</span></a>
                <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.usuarios.masivo') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.usuarios.masivo') }}"><span class="material-symbols-outlined">group_add</span><span>Carga Masiva (CU05)</span></a>
                <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.notas.index') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.notas.index') }}"><span class="material-symbols-outlined">edit_note</span><span>Registro de Notas</span></a>
                <a class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.planificacion.index') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.planificacion.index') }}"><span class="material-symbols-outlined">calendar_month</span><span>Planificación de Grupos</span></a>
                <a class="mt-3 flex items-center gap-3 rounded-lg border-t border-gray-200 px-3 py-2 text-sm font-semibold {{ request()->routeIs('admin.settings') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50' }}" href="{{ route('admin.settings') }}"><span class="material-symbols-outlined">settings</span><span>Settings</span></a>
            </div>
        </div>
        <div class="border-t border-gray-200 pt-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full border border-gray-200 bg-gray-50 text-gray-600"><span class="material-symbols-outlined text-sm">account_circle</span></div>
                    <div><p class="text-sm font-semibold text-gray-900">Cajero Central</p><p class="text-[10px] text-gray-500">Administrator</p></div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">@csrf<button type="submit" class="rounded-lg border border-gray-200 p-1 text-gray-500 hover:text-gray-900"><span class="material-symbols-outlined text-xl">logout</span></button></form>
            </div>
        </div>
    </div>
</nav>
<main class="flex-1 px-4 py-6 md:px-8">
    @if(session('success'))<div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700">{{ session('success') }}</div>@endif
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div class="flex items-center gap-3">
            <h2 class="text-2xl font-semibold text-gray-900">Solicitudes Rechazadas</h2>
            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">{{ $preinscripciones->count() }} Rechazados</span>
        </div>
        <div class="relative w-full md:w-72">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-lg">search</span>
            <input class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 pl-10 text-sm text-gray-900 placeholder-gray-400 focus:border-gray-300 focus:outline-none focus:ring-1 focus:ring-gray-200" placeholder="Buscar por CI o Nombre..." type="text">
        </div>
    </div>
    <div class="rounded-xl border border-gray-200 bg-white">
        <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-lg font-semibold text-gray-900">Lista de No Admitidos</h3></div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr><th class="px-6 py-3">Postulante</th><th class="px-6 py-3">CI</th><th class="px-6 py-3">Correo</th><th class="px-6 py-3">Carrera</th><th class="px-6 py-3">Estado</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($preinscripciones as $registro)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $registro->nombres }} {{ $registro->apellidos }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $registro->ci }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $registro->correo }}</td>
                        <td class="px-6 py-4"><div class="font-medium text-gray-900">{{ $registro->carrera_1 }}</div>@if($registro->carrera_2)<div class="text-xs text-gray-500">2da: {{ $registro->carrera_2 }}</div>@endif</td>
                        <td class="px-6 py-4">
                            @if($registro->estado == 'En proceso')<span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">En proceso</span>
                            @elseif($registro->estado == 'Habilitado')<span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">Habilitado</span>
                            @elseif($registro->estado == 'Rechazado')<span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Rechazado</span>
                            @elseif($registro->estado == 'Aprobado')<span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Aprobado</span>
                            @elseif($registro->estado == 'Reprobado')<span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700">Reprobado</span>
                            @else<span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">{{ $registro->estado }}</span>@endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</main>
</div>
<script>function toggleSidebar() { document.getElementById('mobile-sidebar').classList.toggle('-translate-x-full'); }</script>
</body></html>