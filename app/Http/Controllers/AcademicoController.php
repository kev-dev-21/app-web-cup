<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AcademicoController extends Controller
{
    public function masivoIndex()
    {
        return view('admin.usuarios.masivo');
    }

    public function cargaMasiva(Request $request)
    {
        $request->validate([
            'postulantes' => 'required|array|min:1',
            'postulantes.*.nombres' => 'required|string|max:255',
            'postulantes.*.apellidos' => 'required|string|max:255',
            'postulantes.*.ci' => 'required|string|max:20',
            'postulantes.*.correo' => 'required|email|max:255',
        ]);

        $postulantesData = $request->input('postulantes');
        $carrera = DB::table('carreras')->first();
        $carreraId = $carrera ? $carrera->id : null;

        DB::transaction(function () use ($postulantesData, $carreraId) {
            foreach ($postulantesData as $row) {
                // Create user profile if it does not exist
                $userId = DB::table('users')->where('email', $row['correo'])->value('id');
                if (!$userId) {
                    $userId = DB::table('users')->insertGetId([
                        'name' => $row['nombres'] . ' ' . $row['apellidos'],
                        'email' => $row['correo'],
                        'password' => Hash::make('postulante123'),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Create applicant profile
                $postulanteId = DB::table('postulantes')->insertGetId([
                    'ci' => $row['ci'],
                    'nombres' => $row['nombres'],
                    'apellidos' => $row['apellidos'],
                    'correo' => $row['correo'],
                    'fecha_nacimiento' => '2000-01-01',
                    'estado_admision' => 'En proceso',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Create career registration relation
                if ($carreraId) {
                    DB::table('postulaciones')->insert([
                        'postulante_id' => $postulanteId,
                        'carrera_opcion1_id' => $carreraId,
                        'promedio_general' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Create matching payment record in pagos
                DB::table('pagos')->insert([
                    'ci_postulante' => $row['ci'],
                    'monto' => 350.00,
                    'codigo_transaccion' => 'TX-' . strtoupper(bin2hex(random_bytes(4))),
                    'estado' => 'Pendiente',
                    'fecha' => now()->toDateString(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()->back()->with('success', 'Lote de postulantes cargado correctamente.');
    }

    public function notasIndex()
    {
        $materia = DB::table('materias')->first();
        $materiaId = $materia ? $materia->id : 1;

        $postulantes = DB::table('postulantes')
            ->leftJoin('notas', function ($join) use ($materiaId) {
                $join->on('postulantes.id', '=', 'notas.postulante_id')
                     ->where('notas.materia_id', '=', $materiaId);
            })
            ->whereIn('postulantes.estado_admision', ['Habilitado', 'Aprobado', 'Reprobado'])
            ->select(
                'postulantes.id',
                'postulantes.nombres',
                'postulantes.apellidos',
                'postulantes.ci',
                'postulantes.estado_admision',
                'notas.examen_1',
                'notas.examen_2',
                'notas.examen_3',
                'notas.promedio_materia as promedio'
            )
            ->orderBy('postulantes.id', 'desc')
            ->paginate(10);

        $configuracion = DB::table('configuraciones')->first();
        $notaAprobacion = $configuracion ? floatval($configuracion->nota_aprobacion) : 60;

        return view('admin.notas.index', compact('postulantes', 'materiaId', 'notaAprobacion'));
    }

    public function guardarNotas(Request $request, $id)
    {
        $request->validate([
            'examen_1' => 'required|numeric|min:0|max:100',
            'examen_2' => 'required|numeric|min:0|max:100',
            'examen_3' => 'required|numeric|min:0|max:100',
        ]);

        $materia = DB::table('materias')->first();
        $materiaId = $materia ? $materia->id : 1;

        $ex1 = floatval($request->examen_1);
        $ex2 = floatval($request->examen_2);
        $ex3 = floatval($request->examen_3);
        $promedio = ($ex1 + $ex2 + $ex3) / 3.0;

        $configuracion = DB::table('configuraciones')->first();
        $notaAprobacion = $configuracion ? floatval($configuracion->nota_aprobacion) : 51.0;

        $estado = ($promedio >= $notaAprobacion) ? 'Aprobado' : 'Reprobado';

        DB::transaction(function () use ($id, $materiaId, $ex1, $ex2, $ex3, $promedio, $estado) {
            DB::table('notas')->updateOrInsert(
                ['postulante_id' => $id, 'materia_id' => $materiaId],
                [
                    'examen_1' => $ex1,
                    'examen_2' => $ex2,
                    'examen_3' => $ex3,
                    'promedio_materia' => $promedio,
                    'updated_at' => now()
                ]
            );

            DB::table('postulantes')
                ->where('id', $id)
                ->update([
                    'estado_admision' => $estado,
                    'updated_at' => now()
                ]);
        });

        return redirect()->back()->with('success', 'Calificaciones y estado de admisión actualizados con éxito.');
    }
}
