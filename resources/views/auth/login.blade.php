<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CUP - FICCT | Sistema de Admisión</title>

<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family: 'Source Sans 3', sans-serif;
}
h1,h2,h3,h4,h5,h6 {
    font-family: 'Sora', sans-serif;
}
</style>
</head>

<body class="min-h-screen flex">

<!-- LEFT SIDE (BACKGROUND) -->
<div class="hidden lg:flex w-1/2 relative">
    <img src="{{ asset('assets/images/img_43d420b17b.png') }}"
         class="absolute inset-0 w-full h-full object-cover"
         alt="UAGRM Background">

    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/60"></div>

    <!-- Content -->
    <div class="relative z-10 flex flex-col justify-center px-16 text-white">
        <h1 class="text-4xl font-bold mb-4">CUP - FICCT</h1>
        <p class="text-lg text-gray-200">
            Sistema de Admisión Universitaria<br>
            Facultad de Ingeniería en Ciencias de la Computación y Telecomunicaciones
        </p>

        <div class="mt-8 text-sm text-gray-300">
            Accede con tu cuenta para gestionar postulaciones, notas y procesos de admisión.
        </div>
    </div>
</div>

<!-- RIGHT SIDE (LOGIN) -->
<div class="w-full lg:w-1/2 flex items-center justify-center bg-gray-50 p-6">

    <div class="w-full max-w-md">

        <!-- CARD -->
        <div class="bg-white/70 backdrop-blur-2xl border border-white/40 shadow-2xl rounded-2xl p-8">

            <!-- HEADER -->
            <div class="text-center mb-6">
                <img src="{{ asset('assets/images/img_e52df211bb.png') }}"
                     class="mx-auto mb-3 max-h-16"
                     alt="Logo">

                <h2 class="text-2xl font-semibold text-gray-900">Bienvenido</h2>
                <p class="text-sm text-gray-500">Inicia sesión para continuar</p>
            </div>

            <!-- FORM -->
            <form action="{{ url('/') }}" method="POST" class="space-y-5">
                @csrf

                <!-- EMAIL -->
                <div>
                    <label class="text-sm font-medium text-gray-700">Correo</label>
                    <input type="email" name="email"
                        value="{{ old('email') }}"
                        placeholder="tu_correo@uagrm.edu.bo"
                        class="w-full mt-1 px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-400 outline-none">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- PASSWORD -->
                <div>
                    <div class="flex justify-between">
                        <label class="text-sm font-medium text-gray-700">Contraseña</label>
                        <a href="#" class="text-xs text-gray-500 hover:text-gray-700">
                            ¿Olvidaste tu contraseña?
                        </a>
                    </div>

                    <div class="relative mt-1">
                        <input type="password" id="password" name="password"
                            placeholder="••••••••"
                            class="w-full px-4 py-2.5 border rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-400 outline-none pr-10">

                        <button type="button"
                            class="absolute right-3 top-2.5 text-gray-400"
                            aria-label="toggle">
                            <span class="material-symbols-outlined">visibility</span>
                        </button>
                    </div>
                </div>

                <!-- BUTTON -->
                <button class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 rounded-lg transition">
                    Iniciar Sesión
                </button>

                <!-- LINK -->
                <p class="text-center text-sm text-gray-600">
                    ¿Eres nuevo?
                    <a href="{{ url('/preinscripcion') }}" class="font-semibold text-red-600 hover:underline">
                        Preinscríbete aquí
                    </a>
                </p>
            </form>
        </div>

        <p class="text-center text-xs text-gray-400 mt-4">
            © 2024 CUP - FICCT
        </p>
    </div>
</div>

<!-- SCRIPT -->
<script>
document.querySelector('button[aria-label="toggle"]').addEventListener('click', () => {
    const input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
});
</script>

</body>
</html>