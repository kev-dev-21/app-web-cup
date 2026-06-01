<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConfiguracionController extends Controller
{
    public function index()
    {
        $configuracion = DB::table('configuraciones')->first();
        return view('admin.settings', compact('configuracion'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'limite_alumnos_grupo' => 'required|integer|min:1',
            'nota_aprobacion' => 'required|numeric|min:0|max:100',
        ]);

        $exists = DB::table('configuraciones')->first();

        if ($exists) {
            DB::table('configuraciones')
                ->where('id', $exists->id)
                ->update([
                    'limite_alumnos_grupo' => $validated['limite_alumnos_grupo'],
                    'nota_aprobacion' => $validated['nota_aprobacion'],
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('configuraciones')->insert([
                'limite_alumnos_grupo' => $validated['limite_alumnos_grupo'],
                'nota_aprobacion' => $validated['nota_aprobacion'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Configuración actualizada correctamente.');
    }
}
