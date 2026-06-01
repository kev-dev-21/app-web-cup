<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Preinscripcion extends Model
{
    protected $table = 'preinscripciones';

    protected $fillable = [
        'ci', 'nombres', 'apellidos', 'fecha_nac', 'genero', 'telefono', 
        'email', 'carrera_1', 'carrera_2', 'comprobante_ci', 'comprobante_bachiller', 'estado'
    ];
}
