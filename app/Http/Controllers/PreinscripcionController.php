<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Preinscripcion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PreinscripcionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ci' => 'required|string|max:20',
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'fecha_nac' => 'required|date',
            'genero' => 'required|string',
            'telefono' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'carrera_1' => 'required|string|max:255',
            'carrera_2' => 'nullable|string|max:255',
            'foto_ci' => 'required|file|image|max:5000',
            'comprobante_pago' => 'required|file|image|max:5000',
            'titulo_bachiller' => 'required|file|image|max:5000',
        ]);

        $foto_ci_path = null;
        if ($request->hasFile('foto_ci')) {
            $foto_ci_path = $request->file('foto_ci')->store('documentos', 'public');
        }

        $comprobante_path = null;
        if ($request->hasFile('comprobante_pago')) {
            $comprobante_path = $request->file('comprobante_pago')->store('documentos', 'public');
        }

        $titulo_bachiller_path = null;
        if ($request->hasFile('titulo_bachiller')) {
            $titulo_bachiller_path = $request->file('titulo_bachiller')->store('documentos', 'public');
        }

        DB::transaction(function () use ($validated, $foto_ci_path, $comprobante_path, $titulo_bachiller_path) {
            // 1. Insert into postulantes table
            $postulanteId = DB::table('postulantes')->insertGetId([
                'ci' => $validated['ci'],
                'nombres' => $validated['nombres'],
                'apellidos' => $validated['apellidos'],
                'correo' => $validated['email'],
                'fecha_nacimiento' => $validated['fecha_nac'],
                'estado_admision' => 'En proceso',
                'foto_ci_path' => $foto_ci_path,
                'comprobante_path' => $comprobante_path,
                'titulo_bachiller_path' => $titulo_bachiller_path,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 2. Resolve Carrera IDs
            $carrera1Id = DB::table('carreras')->where('nombre', $validated['carrera_1'])->value('id');
            if (!$carrera1Id) {
                $carrera1Id = DB::table('carreras')->first()->id ?? 1;
            }

            $carrera2Id = null;
            if (!empty($validated['carrera_2'])) {
                $carrera2Id = DB::table('carreras')->where('nombre', $validated['carrera_2'])->value('id');
            }

            // 3. Insert into postulaciones table
            DB::table('postulaciones')->insert([
                'postulante_id' => $postulanteId,
                'carrera_opcion1_id' => $carrera1Id,
                'carrera_opcion2_id' => $carrera2Id,
                'promedio_general' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 4. Create user profile for the applicant so they can login
            $userId = DB::table('users')->where('email', $validated['email'])->value('id');
            if (!$userId) {
                DB::table('users')->insert([
                    'name' => $validated['nombres'] . ' ' . $validated['apellidos'],
                    'email' => $validated['email'],
                    'password' => Hash::make('postulante123'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // 5. Also save in preinscripciones table for backward compatibility if needed
            Preinscripcion::create(array_merge($validated, [
                'comprobante_ci' => $foto_ci_path,
                'comprobante_bachiller' => null,
                'estado' => 'pendiente'
            ]));

            // 6. Create matching payment record in pagos
            DB::table('pagos')->insert([
                'ci_postulante' => $validated['ci'],
                'monto' => 350.00,
                'codigo_transaccion' => 'TX-' . strtoupper(bin2hex(random_bytes(4))),
                'estado' => 'Pendiente',
                'fecha' => now()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect('/preinscripcion')->with('success', 'Preinscripción enviada correctamente.');
    }

    public function index(Request $request)
    {
        $query = DB::table('postulantes')
            ->join('postulaciones', 'postulantes.id', '=', 'postulaciones.postulante_id')
            ->leftJoin('carreras as c1', 'postulaciones.carrera_opcion1_id', '=', 'c1.id')
            ->leftJoin('carreras as c2', 'postulaciones.carrera_opcion2_id', '=', 'c2.id')
            ->select(
                'postulantes.id',
                'postulantes.ci',
                'postulantes.nombres',
                'postulantes.apellidos',
                'postulantes.correo',
                'postulantes.estado_admision as estado',
                'postulantes.created_at',
                'postulantes.foto_ci_path',
                'postulantes.comprobante_path',
                'postulantes.titulo_bachiller_path',
                'c1.nombre as carrera_1',
                'c2.nombre as carrera_2'
            )
            ->whereIn('postulantes.estado_admision', ['En proceso', 'Habilitado', 'Rechazado']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('postulantes.nombres', 'ILIKE', "%{$search}%")
                  ->orWhere('postulantes.apellidos', 'ILIKE', "%{$search}%")
                  ->orWhere('postulantes.ci', 'ILIKE', "%{$search}%");
            });
        }

        $preinscripciones = $query->orderBy('postulantes.created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $totalHoy = DB::table('postulantes')->whereDate('created_at', \Carbon\Carbon::today())->count();
        $pendientes = DB::table('postulantes')->where('estado_admision', 'En proceso')->count();
        $procesados = DB::table('postulantes')->where('estado_admision', '!=', 'En proceso')->count();

        return view('admin.dashboard', compact('preinscripciones', 'totalHoy', 'pendientes', 'procesados'));
    }

    public function aprobados()
    {
        $preinscripciones = DB::table('postulantes')
            ->join('postulaciones', 'postulantes.id', '=', 'postulaciones.postulante_id')
            ->leftJoin('carreras as c1', 'postulaciones.carrera_opcion1_id', '=', 'c1.id')
            ->leftJoin('carreras as c2', 'postulaciones.carrera_opcion2_id', '=', 'c2.id')
            ->select(
                'postulantes.id',
                'postulantes.ci',
                'postulantes.nombres',
                'postulantes.apellidos',
                'postulantes.correo',
                'postulantes.estado_admision as estado',
                'postulantes.created_at',
                'postulantes.foto_ci_path',
                'postulantes.comprobante_path',
                'postulantes.titulo_bachiller_path',
                'c1.nombre as carrera_1',
                'c2.nombre as carrera_2'
            )
            ->where('postulantes.estado_admision', 'Habilitado')
            ->orderBy('postulantes.created_at', 'desc')
            ->get();

        return view('admin.aprobados', compact('preinscripciones'));
    }

    public function rechazados()
    {
        $preinscripciones = DB::table('postulantes')
            ->join('postulaciones', 'postulantes.id', '=', 'postulaciones.postulante_id')
            ->leftJoin('carreras as c1', 'postulaciones.carrera_opcion1_id', '=', 'c1.id')
            ->leftJoin('carreras as c2', 'postulaciones.carrera_opcion2_id', '=', 'c2.id')
            ->select(
                'postulantes.id',
                'postulantes.ci',
                'postulantes.nombres',
                'postulantes.apellidos',
                'postulantes.correo',
                'postulantes.estado_admision as estado',
                'postulantes.created_at',
                'postulantes.foto_ci_path',
                'postulantes.comprobante_path',
                'postulantes.titulo_bachiller_path',
                'c1.nombre as carrera_1',
                'c2.nombre as carrera_2'
            )
            ->where('postulantes.estado_admision', 'Rechazado')
            ->orderBy('postulantes.created_at', 'desc')
            ->get();

        return view('admin.rechazados', compact('preinscripciones'));
    }

    public function cambiarEstado(Request $request, $id)
    {
        $request->validate([
            'nuevo_estado' => 'required|in:En proceso,Habilitado,Rechazado,Aprobado,Reprobado'
        ]);

        DB::transaction(function () use ($id, $request) {
            $postulante = DB::table('postulantes')->where('id', $id)->first();
            if ($postulante) {
                // 1. Update Postulante State
                DB::table('postulantes')
                    ->where('id', $id)
                    ->update([
                        'estado_admision' => $request->nuevo_estado,
                        'updated_at' => now()
                    ]);

                // 2. Update Pago State
                if ($request->nuevo_estado === 'Habilitado') {
                    $pagoEstado = 'Aprobado';
                } elseif ($request->nuevo_estado === 'Rechazado') {
                    $pagoEstado = 'Rechazado';
                } elseif ($request->nuevo_estado === 'En proceso') {
                    $pagoEstado = 'Pendiente';
                } else {
                    $pagoEstado = 'Aprobado';
                }

                $pagoExists = DB::table('pagos')->where('ci_postulante', $postulante->ci)->exists();
                if ($pagoExists) {
                    DB::table('pagos')
                        ->where('ci_postulante', $postulante->ci)
                        ->update([
                            'estado' => $pagoEstado,
                            'updated_at' => now()
                        ]);
                } else {
                    DB::table('pagos')->insert([
                        'ci_postulante' => $postulante->ci,
                        'monto' => 350.00,
                        'codigo_transaccion' => 'TX-' . strtoupper(bin2hex(random_bytes(4))),
                        'estado' => $pagoEstado,
                        'fecha' => now()->toDateString(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        return redirect()->back()->with('success', 'Estado actualizado correctamente.');
    }

    public function validateRegistro(Request $request, $id)
    {
        $registro = Preinscripcion::findOrFail($id);
        
        $request->validate([
            'estado' => 'required|in:aprobado,rechazado'
        ]);

        $registro->estado = $request->estado;
        $registro->save();

        return redirect('/admin/dashboard')->with('success', 'Estado actualizado correctamente.');
    }
}
