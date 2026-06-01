<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PagoController extends Controller
{
    public function index()
    {
        $pagos = DB::table('pagos')
            ->join('postulantes', 'pagos.ci_postulante', '=', 'postulantes.ci')
            ->select(
                'pagos.id',
                'pagos.ci_postulante',
                'postulantes.nombres',
                'postulantes.apellidos',
                'pagos.codigo_transaccion',
                'pagos.monto',
                'pagos.fecha',
                'pagos.estado',
                'postulantes.estado_admision as estado_admision'
            )
            ->orderBy('pagos.fecha', 'desc')
            ->get();

        return view('admin.pagos', compact('pagos'));
    }
}
