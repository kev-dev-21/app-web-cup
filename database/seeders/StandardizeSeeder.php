<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StandardizeSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // 1. Any postulante with state 'Aprobado' or 'Admitido' but NO grades -> 'Habilitado'
            $postulantesSinNotas = DB::table('postulantes')
                ->leftJoin('notas', 'postulantes.id', '=', 'notas.postulante_id')
                ->whereIn('postulantes.estado_admision', ['Aprobado', 'Admitido'])
                ->whereNull('notas.promedio_materia')
                ->pluck('postulantes.id');

            if ($postulantesSinNotas->isNotEmpty()) {
                DB::table('postulantes')
                    ->whereIn('id', $postulantesSinNotas)
                    ->update(['estado_admision' => 'Habilitado', 'updated_at' => now()]);
            }

            // 2. Any postulante with state 'No admitido' -> 'Rechazado'
            DB::table('postulantes')
                ->where('estado_admision', 'No admitido')
                ->update(['estado_admision' => 'Rechazado', 'updated_at' => now()]);
        });
    }
}
