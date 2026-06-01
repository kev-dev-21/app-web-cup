<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Preinscripcion;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PreinscripcionTest extends TestCase
{
    public function test_form_submission_creates_preinscripcion_successfully(): void
    {
        Storage::fake('public');

        // Clean any existing test record
        Preinscripcion::where('ci', '1234567')->delete();
        \Illuminate\Support\Facades\DB::table('postulantes')->where('ci', '1234567')->delete();

        $response = $this->post('/preinscripcion', [
            'ci' => '1234567',
            'nombres' => 'Juan',
            'apellidos' => 'Pérez',
            'fecha_nac' => '2000-01-01',
            'genero' => 'Masculino',
            'telefono' => '70000000',
            'email' => 'juan.perez@example.com',
            'carrera_1' => 'Ingeniería Informática',
            'carrera_2' => 'Ingeniería en Sistemas',
            'foto_ci' => UploadedFile::fake()->create('foto_ci.jpg', 100),
            'comprobante_pago' => UploadedFile::fake()->create('comprobante_pago.jpg', 100),
            'titulo_bachiller' => UploadedFile::fake()->create('titulo_bachiller.jpg', 100),
        ]);

        $response->assertRedirect('/preinscripcion');
        $response->assertSessionHas('success', 'Preinscripción enviada correctamente.');

        // Clean up
        Preinscripcion::where('ci', '1234567')->delete();
        \Illuminate\Support\Facades\DB::table('postulantes')->where('ci', '1234567')->delete();
    }
}
