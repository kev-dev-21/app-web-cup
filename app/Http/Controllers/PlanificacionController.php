<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlanificacionController extends Controller
{
    public function index()
    {
        $limite = DB::table('configuraciones')->value('limite_alumnos_grupo') ?? 40;
        $admitidosCount = DB::table('postulantes')->where('estado_admision', 'Habilitado')->count();
        $gruposCalculados = max(0, intval(ceil($admitidosCount / $limite)));
        $aulasCount = DB::table('aulas')->count();

        // 4 mandatory subjects
        $materias = DB::table('materias')
            ->where(function ($q) {
                $q->where('nombre', 'ILIKE', '%Matemáticas%')
                  ->orWhere('nombre', 'ILIKE', '%Física%')
                  ->orWhere('nombre', 'ILIKE', '%Inglés%')
                  ->orWhere('nombre', 'ILIKE', '%Computación%');
            })
            ->get();

        // Fetch groups and join with assignments
        $grupos = DB::table('grupos')
            ->get()
            ->map(function ($grupo) use ($materias) {
                $grupo->alumnos_count = DB::table('postulantes')->where('grupo_id', $grupo->id)->count();
                $grupo->postulantes = DB::table('postulantes')->where('grupo_id', $grupo->id)->get();

                $asignaciones = DB::table('asignaciones_academicas')
                    ->join('materias', 'asignaciones_academicas.materia_id', '=', 'materias.id')
                    ->leftJoin('docentes', 'asignaciones_academicas.docente_id', '=', 'docentes.id')
                    ->leftJoin('users', 'docentes.user_id', '=', 'users.id')
                    ->leftJoin('aulas', 'asignaciones_academicas.aula_id', '=', 'aulas.id')
                    ->leftJoin('horarios', 'asignaciones_academicas.horario_id', '=', 'horarios.id')
                    ->where('asignaciones_academicas.grupo_id', $grupo->id)
                    ->select(
                        'asignaciones_academicas.id',
                        'materias.id as materia_id',
                        'materias.nombre as materia_nombre',
                        'users.name as docente_nombre',
                        'aulas.nombre as aula_nombre',
                        'horarios.hora_inicio',
                        'horarios.hora_fin',
                        'horarios.turno',
                        'asignaciones_academicas.dia'
                    )
                    ->get();

                $mapped = [];
                $assignedCount = 0;
                foreach ($materias as $materia) {
                    $found = $asignaciones->firstWhere('materia_id', $materia->id);
                    if ($found) {
                        $mapped[$materia->id] = $found;
                        if ($found->docente_nombre || $found->aula_nombre) {
                            $assignedCount++;
                        }
                    } else {
                        $mapped[$materia->id] = null;
                    }
                }

                $grupo->asignaciones = $mapped;
                $grupo->asignadas_count = $assignedCount;

                return $grupo;
            });

        // Master lists for modal dropdowns
        $docentes = DB::table('docentes')
            ->join('users', 'docentes.user_id', '=', 'users.id')
            ->select('docentes.id', 'users.name')
            ->get();

        $aulas = DB::table('aulas')->get();
        $horarios = DB::table('horarios')->get();

        return view('admin.planificacion.index', compact(
            'admitidosCount',
            'limite',
            'gruposCalculados',
            'aulasCount',
            'grupos',
            'docentes',
            'aulas',
            'horarios',
            'materias'
        ));
    }

    public function generarGrupos(Request $request)
    {
        $admitidos = DB::table('postulantes')
            ->where('estado_admision', 'Habilitado')
            ->orderBy('id', 'asc')
            ->get();

        if ($admitidos->isEmpty()) {
            return redirect()->back()->with('error', 'No existen postulantes admitidos en el sistema para agrupar.');
        }

        $limite = DB::table('configuraciones')->value('limite_alumnos_grupo') ?? 40;
        $numGrupos = max(1, intval(ceil($admitidos->count() / $limite)));

        DB::transaction(function () use ($admitidos, $numGrupos) {
            // Delete old group assignments from postulantes
            DB::table('postulantes')->update(['grupo_id' => null]);
            // Delete old academic assignments and groups
            DB::table('asignaciones_academicas')->delete();
            DB::table('grupos')->delete();

            $letras = range('A', 'Z');
            $grupoIds = [];

            // Create new groups
            for ($i = 0; $i < $numGrupos; $i++) {
                $nombre = "Grupo " . ($letras[$i] ?? ($i + 1));
                $grupoIds[] = DB::table('grupos')->insertGetId([
                    'nombre' => $nombre,
                    'gestion' => now()->year,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            // Distribute students evenly
            $studentIndex = 0;
            foreach ($admitidos as $postulante) {
                $grupoId = $grupoIds[$studentIndex % $numGrupos];
                DB::table('postulantes')
                    ->where('id', $postulante->id)
                    ->update(['grupo_id' => $grupoId]);
                $studentIndex++;
            }
        });

        return redirect()->back()->with('success', 'Grupos calculados y estudiantes asignados correctamente.');
    }

    public function asignarDocente(Request $request, $grupo_id)
    {
        $request->validate([
            'docente_id' => 'required|exists:docentes,id',
            'materia_id' => 'required|exists:materias,id',
        ]);

        DB::table('asignaciones_academicas')->updateOrInsert(
            [
                'grupo_id' => $grupo_id,
                'materia_id' => $request->materia_id
            ],
            [
                'docente_id' => $request->docente_id,
                'updated_at' => now()
            ]
        );

        return redirect()->back()->with('success', 'Docente asignado correctamente al grupo.');
    }

    public function asignarHorario(Request $request, $grupo_id)
    {
        $request->validate([
            'aula_id' => 'required|exists:aulas,id',
            'horario_id' => 'required|exists:horarios,id',
            'dia' => 'required|string|max:50',
            'materia_id' => 'required|exists:materias,id',
        ]);

        DB::table('asignaciones_academicas')->updateOrInsert(
            [
                'grupo_id' => $grupo_id,
                'materia_id' => $request->materia_id
            ],
            [
                'aula_id' => $request->aula_id,
                'horario_id' => $request->horario_id,
                'dia' => $request->dia,
                'updated_at' => now()
            ]
        );

        return redirect()->back()->with('success', 'Horario y aula asignados correctamente al grupo.');
    }
}
