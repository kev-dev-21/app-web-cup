<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PreinscripcionController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\AcademicoController;
use App\Http\Controllers\PlanificacionController;

/*
|--------------------------------------------------------------------------
| Web Routes - Portal de Admisión CUP - FICCT
|--------------------------------------------------------------------------
*/

// 1. El Login ahora es la pantalla de entrada principal
Route::get('/', function () {
    return view('auth.login');
})->name('login');
Route::post('/', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 2. El Formulario Público de Bachilleres
Route::get('/preinscripcion', function () {
    return view('formulario');
});
Route::post('/preinscripcion', [PreinscripcionController::class, 'store']);

// 3. Módulo de Administración (Protegido por Auth)
Route::prefix('admin')->middleware('auth')->group(function () {
    
    // Panel Principal del Cajero/Validador
    Route::get('/dashboard', [PreinscripcionController::class, 'index'])->name('admin.dashboard');

    // Panel con Vista de Validación Activa (Opcional, si pasamos id para el modal)
    Route::get('/dashboard-modal', function () {
        return view('admin.dashboard_modal');
    });

    Route::post('/dashboard/{id}/validate', [PreinscripcionController::class, 'validateRegistro']);
    Route::post('/validar/{id}', [PreinscripcionController::class, 'cambiarEstado'])->name('admin.validar');

    // New modules
    Route::get('/aprobados', [PreinscripcionController::class, 'aprobados'])->name('admin.aprobados');
    Route::get('/rechazados', [PreinscripcionController::class, 'rechazados'])->name('admin.rechazados');
    Route::get('/pagos', [PagoController::class, 'index'])->name('admin.pagos');
    Route::get('/settings', [ConfiguracionController::class, 'index'])->name('admin.settings');
    Route::post('/settings', [ConfiguracionController::class, 'update'])->name('admin.settings.update');

    // Core Academic Modules (CU05, CU06, CU07)
    Route::get('/usuarios/masivo', [AcademicoController::class, 'masivoIndex'])->name('admin.usuarios.masivo');
    Route::post('/usuarios/masivo', [AcademicoController::class, 'cargaMasiva'])->name('admin.usuarios.masivo.store');
    Route::get('/notas', [AcademicoController::class, 'notasIndex'])->name('admin.notas.index');
    Route::post('/notas/{id}', [AcademicoController::class, 'guardarNotas'])->name('admin.notas.store');

    // Group Planning / Infrastructure (CU08, CU09, CU10, CU11)
    Route::get('/planificacion', [PlanificacionController::class, 'index'])->name('admin.planificacion.index');
    Route::post('/planificacion/generar', [PlanificacionController::class, 'generarGrupos'])->name('admin.planificacion.generar');
    Route::post('/planificacion/docente/{grupo_id}', [PlanificacionController::class, 'asignarDocente'])->name('admin.planificacion.docente');
    Route::post('/planificacion/horario/{grupo_id}', [PlanificacionController::class, 'asignarHorario'])->name('admin.planificacion.horario');
});

// RUTA TEMPORAL PARA REPARAR LA CONTRASEÑA
Route::get('/fix-pass', function () {
    \Illuminate\Support\Facades\DB::table('users')
        ->where('email', 'admin@uagrm.edu.bo')
        ->update([
            'password' => \Illuminate\Support\Facades\Hash::make('password123')
        ]);
        
    return '¡Contraseña encriptada y arreglada con éxito! Ya puedes volver al login.';
});