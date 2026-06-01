<!DOCTYPE html><html class="light" lang="es" style=""><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Formulario de Preinscripción CUP - FICCT</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&amp;family=Source+Sans+3:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              "colors": {
                      "secondary": "#b7102a",
                      "background": "#f3fcf0",
                      "on-tertiary": "#ffffff",
                      "inverse-primary": "#b0c7f1",
                      "outline-variant": "#c4c6cf",
                      "surface-bright": "#f3fcf0",
                      "cerulean": "#457b9d",
                      "surface-container-low": "#edf6ea",
                      "surface-tint": "#485f84",
                      "punch-red": "#e63946",
                      "on-tertiary-fixed-variant": "#064c6b",
                      "primary": "#031f41",
                      "on-primary-fixed": "#001b3c",
                      "on-secondary-fixed-variant": "#92001c",
                      "secondary-fixed-dim": "#ffb3b1",
                      "on-tertiary-container": "#6fa4c7",
                      "tertiary-fixed-dim": "#98cdf2",
                      "on-secondary-fixed": "#410007",
                      "surface": "#f3fcf0",
                      "primary-container": "#1d3557",
                      "on-error": "#ffffff",
                      "on-primary": "#ffffff",
                      "on-background": "#161d16",
                      "oxford-navy": "#1d3557",
                      "on-surface": "#161d16",
                      "primary-fixed-dim": "#b0c7f1",
                      "surface-container-lowest": "#ffffff",
                      "secondary-fixed": "#ffdad8",
                      "honeydew": "#f1faee",
                      "tertiary": "#002234",
                      "inverse-on-surface": "#eaf3e7",
                      "on-surface-variant": "#44474e",
                      "inverse-surface": "#2a322b",
                      "outline": "#74777f",
                      "surface-container-highest": "#dce5d9",
                      "surface-container-high": "#e2ebdf",
                      "on-primary-container": "#879ec6",
                      "on-secondary": "#ffffff",
                      "on-primary-fixed-variant": "#30476a",
                      "on-tertiary-fixed": "#001e2e",
                      "on-secondary-container": "#fffbff",
                      "secondary-container": "#db313f",
                      "error-container": "#ffdad6",
                      "error": "#ba1a1a",
                      "tertiary-container": "#003953",
                      "tertiary-fixed": "#c7e7ff",
                      "on-error-container": "#93000a",
                      "surface-variant": "#dce5d9",
                      "surface-dim": "#d4ddd1",
                      "frosted-blue": "#a8dadc",
                      "primary-fixed": "#d5e3ff",
                      "surface-container": "#e7f0e5"
              },
              "borderRadius": {
                      "DEFAULT": "0.125rem",
                      "lg": "0.25rem",
                      "xl": "0.5rem",
                      "full": "0.75rem"
              },
              "spacing": {
                      "margin-mobile": "16px",
                      "margin-desktop": "40px",
                      "container-max-width": "1200px",
                      "gutter": "24px",
                      "unit": "8px"
              },
              "fontFamily": {
                      "display-lg": [
                              "Inter"
                      ],
                      "headline-lg-mobile": [
                              "Inter"
                      ],
                      "body-md": [
                              "Inter"
                      ],
                      "label-lg": [
                              "Inter"
                      ],
                      "headline-md": [
                              "Inter"
                      ],
                      "headline-lg": [
                              "Inter"
                      ],
                      "body-lg": [
                              "Inter"
                      ],
                      "label-sm": [
                              "Inter"
                      ]
              },
              "fontSize": {
                      "display-lg": [
                              "48px",
                              {
                                      "lineHeight": "56px",
                                      "letterSpacing": "-0.02em",
                                      "fontWeight": "700"
                              }
                      ],
                      "headline-lg-mobile": [
                              "24px",
                              {
                                      "lineHeight": "32px",
                                      "fontWeight": "600"
                              }
                      ],
                      "body-md": [
                              "16px",
                              {
                                      "lineHeight": "24px",
                                      "fontWeight": "400"
                              }
                      ],
                      "label-lg": [
                              "14px",
                              {
                                      "lineHeight": "20px",
                                      "letterSpacing": "0.01em",
                                      "fontWeight": "600"
                              }
                      ],
                      "headline-md": [
                              "24px",
                              {
                                      "lineHeight": "32px",
                                      "fontWeight": "600"
                              }
                      ],
                      "headline-lg": [
                              "32px",
                              {
                                      "lineHeight": "40px",
                                      "fontWeight": "600"
                              }
                      ],
                      "body-lg": [
                              "18px",
                              {
                                      "lineHeight": "28px",
                                      "fontWeight": "400"
                              }
                      ],
                      "label-sm": [
                              "12px",
                              {
                                      "lineHeight": "16px",
                                      "letterSpacing": "0.02em",
                                      "fontWeight": "500"
                              }
                      ]
              }
      },
          },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined';
            font-weight: normal;
            font-style: normal;
            font-size: 24px;
            line-height: 1;
            letter-spacing: normal;
            text-transform: none;
            display: inline-block;
            white-space: nowrap;
            word-wrap: normal;
            direction: ltr;
            -webkit-font-feature-settings: 'liga';
            -webkit-font-smoothing: antialiased;
        }
        body { font-family: 'Source Sans 3', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Sora', sans-serif; letter-spacing: -0.01em; }
        
        .input-field {
            @apply w-full bg-white border border-gray-300 rounded-xl px-4 py-3 text-gray-900 placeholder-gray-400 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition-all font-body-md text-body-md;
        }
        
        .label-text {
            @apply block text-sm font-medium text-white/90 mb-1.5;
        }
        
        .section-title {
            @apply font-headline-md text-white border-b border-white/20 pb-2 mb-4 mt-6;
        }
        
        .drop-zone {
            @apply border-2 border-dashed border-white/30 rounded-xl bg-white/5 backdrop-blur-md p-6 text-center cursor-pointer transition-all duration-300 hover:border-white/60 hover:bg-white/10 flex flex-col items-center justify-center gap-2;
        }
        
        .payment-card {
            @apply flex flex-col items-center justify-center gap-3 p-6 rounded-xl border-2 transition-all duration-200 cursor-pointer w-full text-center relative hover:scale-[1.02] hover:shadow-md backdrop-blur-md;
        }
        
        .payment-card.active {
            @apply border-white bg-white/20 text-white font-semibold shadow-md;
        }
        
        .payment-card.inactive {
            @apply border-white/20 bg-white/5 text-white/60;
        }
        
        /* Select option styling overrides for options to be visible */
        select option {
            background-color: white;
            color: #111827;
        }
    </style>
</head>
<body class="bg-[url('{{ asset('assets/images/img_04be6f3f2b.png') }}')] bg-cover bg-center bg-fixed font-body-md text-white antialiased min-h-screen relative">
<!-- Overlay -->
<div class="absolute inset-0 bg-gradient-to-b from-[#0f172a]/80 to-[#1d3557]/95 z-0"></div>
<!-- Top Navigation Area -->
<nav class="w-full bg-white/5 backdrop-blur-md border-b border-white/10 z-20 relative flex justify-between items-center px-8 py-4">
<div class="font-headline-md text-headline-md font-bold text-white">
                Universidad Admisión
            </div>
<div class="hidden md:flex items-center gap-8 font-label-lg text-label-lg">
    <a class="text-white/60 hover:text-white transition-colors cursor-pointer active:opacity-80" href="{{ route('login') }}">Inicio</a>
    <a class="font-bold border-b-2 pb-1 cursor-pointer active:opacity-80 text-punch-red border-punch-red" href="#">Proceso de Admisión</a>
    <a class="text-white/60 hover:text-white transition-colors cursor-pointer active:opacity-80" href="#">Ayuda</a>
    <a class="text-white/60 hover:text-white transition-colors cursor-pointer active:opacity-80" href="#">Contacto</a>
    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white transition-colors text-sm font-medium ml-4 border border-white/20 rounded-lg px-4 py-2 hover:bg-white/10">
        Iniciar Sesión
    </a>
</div>
</nav>
<!-- Main Content Area -->
<main class="w-full px-margin-mobile md:px-margin-desktop py-8 relative z-10">
<div class="w-full max-w-3xl bg-white/5 backdrop-blur-3xl border border-white/20 rounded-3xl shadow-[0_8px_32px_rgba(0,0,0,0.5)] p-8 relative z-10 mx-auto my-10 max-h-[85vh] overflow-y-auto">
<!-- Header Section -->
<header class="text-center mb-8">
<div class="mx-auto w-auto h-32 mb-4 relative">
<img alt="Escudo FICCT" class="h-full object-contain mx-auto" src="{{ asset('assets/images/img_787f173e14.png') }}">
</div>
<h1 class="font-headline-lg text-headline-lg md:font-display-lg md:text-display-lg text-white mb-1">Formulario de Preinscripción CUP</h1>
<p class="font-body-lg text-body-lg text-white/80">Curso Preuniversitario - Gestión 2026</p>
</header>
<!-- Registration Form -->
<form action="{{ url('/preinscripcion') }}" class="space-y-6" method="POST" enctype="multipart/form-data">
@csrf
@if ($errors->any())
    <div class="bg-red-500/10 border border-red-500/30 backdrop-blur-md rounded-xl p-4 text-red-400 font-label-sm mb-4">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@if (session('success'))
    <div class="bg-green-500/10 border border-green-500/30 backdrop-blur-md rounded-xl p-4 text-green-400 font-label-sm mb-4">
        {{ session('success') }}
    </div>
@endif
<div><h2 class="section-title">1. DATOS PERSONALES</h2><div class="flex flex-col gap-5"><div class="flex flex-col gap-1.5">
<label class="label-text" for="ci">Cédula de Identidad (CI)</label>
<input class="input-field w-full bg-white text-gray-900 placeholder-gray-400" id="ci" name="ci" placeholder="Ej. 1234567" required="" type="text">
</div>
<div class="flex flex-col gap-1.5">
<label class="label-text" for="nombres">Nombres Completos</label>
<input class="input-field w-full bg-white text-gray-900 placeholder-gray-400" id="nombres" name="nombres" placeholder="Ej. Juan" required="" type="text">
</div>
<div class="flex flex-col gap-1.5">
<label class="label-text" for="apellidos">Apellidos</label>
<input class="input-field w-full bg-white text-gray-900 placeholder-gray-400" id="apellidos" name="apellidos" placeholder="Ej. Pérez" required="" type="text">
</div>
<div class="flex flex-col gap-1.5">
<label class="label-text" for="fecha_nac">Fecha de Nacimiento</label>
<input class="input-field w-full bg-white text-gray-900 placeholder-gray-400" id="fecha_nac" name="fecha_nac" required="" type="date">
</div>
<div class="flex flex-col gap-1.5 relative">
<label class="label-text" for="genero">Género</label>
<select class="input-field appearance-none cursor-pointer bg-white text-gray-900" id="genero" name="genero" required="">
<option disabled="" selected="" value="" class="bg-white text-gray-900">Seleccione su género</option>
<option value="Masculino" class="bg-white text-gray-900">Masculino</option>
<option value="Femenino" class="bg-white text-gray-900">Femenino</option>
</select>
</div>
<div class="flex flex-col gap-1.5">
<label class="label-text" for="telefono">Teléfono de Contacto</label>
<input class="input-field w-full bg-white text-gray-900 placeholder-gray-400" id="telefono" name="telefono" placeholder="Ej. 70000000" required="" type="tel">
</div>
<div class="flex flex-col gap-1.5">
<label class="label-text" for="email">Correo Electrónico</label>
<input class="input-field w-full bg-white text-gray-900 placeholder-gray-400" id="email" name="email" placeholder="correo@ejemplo.com" required="" type="email">
</div></div></div><div><h2 class="section-title">2. OPCIONES DE CARRERA</h2><div class="flex flex-col gap-5"><div class="flex flex-col gap-1.5 relative">
<label class="label-text" for="carrera_1">Opción de Carrera 1</label>
<select class="input-field appearance-none cursor-pointer bg-white text-gray-900" id="carrera_1" name="carrera_1" required="">
<option disabled="" selected="" value="" class="bg-white text-gray-900">Seleccione su 1ra opción de carrera</option>
<option value="Ingeniería Informática" class="bg-white text-gray-900">Ingeniería Informática</option>
<option value="Ingeniería en Sistemas" class="bg-white text-gray-900">Ingeniería en Sistemas</option>
<option value="Ingeniería en Redes y Telecomunicaciones" class="bg-white text-gray-900">Ingeniería en Redes y Telecomunicaciones</option>
</select>
</div>
<div class="flex flex-col gap-1.5 relative">
<label class="label-text" for="carrera_2">Opción de Carrera 2</label>
<select class="input-field appearance-none cursor-pointer bg-white text-gray-900" id="carrera_2" name="carrera_2">
<option disabled="" selected="" value="" class="bg-white text-gray-900">Seleccione su 2da opción de carrera (Opcional)</option>
<option value="Ingeniería Informática" class="bg-white text-gray-900">Ingeniería Informática</option>
<option value="Ingeniería en Sistemas" class="bg-white text-gray-900">Ingeniería en Sistemas</option>
<option value="Ingeniería en Redes y Telecomunicaciones" class="bg-white text-gray-900">Ingeniería en Redes y Telecomunicaciones</option>
</select>
</div></div></div><div><h2 class="section-title font-bold text-white">3. Método de Pago</h2><div class="flex flex-col gap-5">
<div class="grid grid-cols-2 gap-4 w-full mb-6"><div class="payment-card active" onclick="switchPaymentMethod('qr')"><span class="material-symbols-outlined text-4xl mb-2">qr_code</span><span class="text-sm md:text-base">Pago con QR</span></div><div class="payment-card inactive" onclick="switchPaymentMethod('card')"><div class="absolute top-2 right-2 text-white hidden checkmark-icon"><span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span></div><span class="material-symbols-outlined text-4xl mb-2">credit_card</span><span class="text-sm md:text-base">Tarjeta de Crédito/Débito</span></div></div>
<!-- QR Code View (Active by default) -->
<div class="flex flex-col items-center justify-center p-8 bg-white/5 backdrop-blur-md rounded-xl border border-white/20" id="qr-view">
<img alt="Código QR" class="w-[200px] h-[200px] mb-4 bg-white/10 p-2 rounded-lg shadow-sm" src="{{ asset('assets/images/img_7de079fe9b.png') }}">
<p class="text-center font-body-md text-white/80 max-w-md">Escanea este código QR desde tu aplicación bancaria móvil para procesar la matrícula de inscripción de forma instantánea.</p>
</div>
<!-- Stripe Elements View (Hidden by default) -->
<div class="hidden flex flex-col gap-4 p-6 bg-white/5 backdrop-blur-md rounded-xl border border-white/20 shadow-sm" id="card-view">
<div class="flex flex-col gap-1.5">
<label class="label-text" for="card_name">Nombre en la Tarjeta</label>
<input class="input-field w-full bg-white text-gray-900 placeholder-gray-400" id="card_name" placeholder="Juan Perez" type="text">
</div>
<div class="flex flex-col gap-1.5 relative">
<label class="label-text" for="card_number">Número de Tarjeta</label>
<div class="relative">
<input class="input-field w-full pr-10 bg-white text-gray-900 placeholder-gray-400" id="card_number" placeholder="4242 4242 4242 4242" type="text">
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-gray-600">lock</span>
</div>
</div>
<div class="grid grid-cols-2 gap-4">
<div class="flex flex-col gap-1.5">
<label class="label-text" for="card_expiry">Fecha de Vencimiento</label>
<input class="input-field w-full bg-white text-gray-900 placeholder-gray-400" id="card_expiry" placeholder="MM / AA" type="text">
</div>
<div class="flex flex-col gap-1.5">
<label class="label-text" for="card_cvc">Código CVC</label>
<input class="input-field w-full bg-white text-gray-900 placeholder-gray-400" id="card_cvc" placeholder="•••" type="text">
</div>
</div>
</div>
<div class="flex flex-col gap-5 mt-2">
<div class="drop-zone w-full" id="drop_ci">
<span class="material-symbols-outlined text-white text-3xl" style="font-variation-settings: 'FILL' 0;">upload_file</span>
<div class="font-label-lg text-white">Cédula de Identidad</div>
<div class="font-label-sm text-white/60">(Formato PDF o Imagen)</div>
<input accept=".pdf,image/*" class="hidden" id="file_ci" name="foto_ci" type="file" required>
</div>
<div class="drop-zone w-full" id="drop_pago">
<span class="material-symbols-outlined text-white text-3xl" style="font-variation-settings: 'FILL' 0;">payments</span>
<div class="font-label-lg text-white">Comprobante de Pago</div>
<div class="font-label-sm text-white/60">(Formato PDF o Imagen)</div>
<input accept=".pdf,image/*" class="hidden" id="file_pago" name="comprobante_pago" type="file" required>
</div>
<div class="drop-zone w-full" id="drop_bachiller">
<span class="material-symbols-outlined text-white text-3xl" style="font-variation-settings: 'FILL' 0;">school</span>
<div class="font-label-lg text-white">Título de Bachiller</div>
<div class="font-label-sm text-white/60">(Formato PDF o Imagen)</div>
<input accept=".pdf,image/*" class="hidden" id="file_bachiller" name="titulo_bachiller" type="file" required>
</div>
</div></div></div><div class="mt-8 pt-6 border-t border-white/20 flex justify-end"><button class="w-full md:w-auto bg-punch-red/80 hover:bg-punch-red backdrop-blur-md border border-white/20 text-white font-label-lg text-label-lg px-8 py-3 rounded-xl shadow-[0_4px_16px_rgba(230,57,70,0.4)] transition-all duration-300 transform hover:scale-[1.02] active:scale-95 font-bold flex items-center justify-center gap-2" type="submit"><span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">send</span>Procesar Pago y Enviar Preinscripción</button></div></form>
</div>
</main>
<!-- Footer Area -->
<footer class="w-full py-8 mt-12 relative z-10 border-t border-white/10 bg-white/5 backdrop-blur-md">
<div class="flex flex-col md:flex-row justify-between items-center px-margin-desktop max-w-container-max-width mx-auto gap-4">
<div class="font-label-sm text-label-sm text-white/60 text-center md:text-left">
                © 2024 Universidad - Sistema de Admisiones. Todos los derechos reservados.
            </div>
<div class="flex gap-6 font-label-sm text-label-sm">
<a class="text-white/60 hover:text-white transition-colors" href="#">Privacidad</a>
<a class="text-white/60 hover:text-white transition-colors" href="#">Términos</a>
<a class="text-white/60 hover:text-white transition-colors" href="#">Soporte Técnico</a>
</div>
</div>
</footer>
<script>
        // Simple drag and drop visual interaction scripts
        ['drop_ci', 'drop_pago', 'drop_bachiller'].forEach(id => {
            const dropZone = document.getElementById(id);
            const inputId = id.replace('drop_', 'file_');
            const input = document.getElementById(inputId);

            dropZone.addEventListener('click', () => input.click());

            dropZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropZone.classList.add('border-white/60', 'bg-white/10');
            });

            dropZone.addEventListener('dragleave', (e) => {
                e.preventDefault();
                dropZone.classList.remove('border-white/60', 'bg-white/10');
            });

            dropZone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropZone.classList.remove('border-white/60', 'bg-white/10');
                if (e.dataTransfer.files.length) {
                    input.files = e.dataTransfer.files;
                    // Visual feedback could be added here
                    dropZone.querySelector('.material-symbols-outlined').textContent = 'check_circle';
                    dropZone.querySelector('.material-symbols-outlined').style.fontVariationSettings = "'FILL' 1";
                }
            });
            
            input.addEventListener('change', () => {
                if(input.files.length) {
                    dropZone.querySelector('.material-symbols-outlined').textContent = 'check_circle';
                    dropZone.querySelector('.material-symbols-outlined').style.fontVariationSettings = "'FILL' 1";
                }
            });
        });
        
        function switchPaymentMethod(method) {
            const cards = document.querySelectorAll('.payment-card');
            const qrView = document.getElementById('qr-view');
            const cardView = document.getElementById('card-view');
            
            cards.forEach(card => {
                card.classList.remove('active');
                card.classList.add('inactive');
                const checkmark = card.querySelector('.checkmark-icon');
                if(checkmark) {
                    checkmark.classList.add('hidden');
                    checkmark.classList.remove('flex');
                }
            });
            
            if (method === 'qr') {
                cards[0].classList.add('active');
                cards[0].classList.remove('inactive');
                const checkmark = cards[0].querySelector('.checkmark-icon');
                if(checkmark) {
                    checkmark.classList.remove('hidden');
                    checkmark.classList.add('flex');
                }
                qrView.classList.remove('hidden');
                cardView.classList.add('hidden');
            } else {
                cards[1].classList.add('active');
                cards[1].classList.remove('inactive');
                const checkmark = cards[1].querySelector('.checkmark-icon');
                if(checkmark) {
                    checkmark.classList.remove('hidden');
                    checkmark.classList.add('flex');
                }
                cardView.classList.remove('hidden');
                qrView.classList.add('hidden');
            }
        }
    </script>


</body></html>