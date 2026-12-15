<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CitaControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_saves_an_appointment(): void
    {
        $response = $this->actingAs(User::factory()->create())->postJson('/citas', [
            'rut' => '12.345.678-5',
            'nombre' => 'Ana',
            'apellido' => 'Pérez',
            'email' => 'ana@example.com',
            'telefono' => '912345678',
            'sucursal' => 'Centro',
            'profesional' => 'Dra. Soto',
            'procedimiento' => 'Limpieza',
            'fecha' => '2026-11-25',
            'hora' => '10:30',
            'duracion' => 30,
            'box' => 'Box 1',
            'valor_tratamiento' => 25000,
        ]);

        $response->assertCreated()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('appointment.rut', '12.345.678-5');

        $this->assertDatabaseHas('citas', [
            'rut' => '12.345.678-5',
            'nombre' => 'Ana',
            'valor_tratamiento' => 25000,
        ]);
    }

    public function test_validation_errors_keep_cors_headers(): void
    {
        $this->actingAs(User::factory()->create())->postJson('/citas', [], [
            'Origin' => 'http://127.0.0.1:5500',
        ])
            ->assertUnprocessable()
            ->assertHeader('Access-Control-Allow-Origin', 'http://127.0.0.1:5500')
            ->assertHeader('Access-Control-Allow-Credentials', 'true');
    }

    public function test_it_handles_cors_preflight_requests(): void
    {
        $this->options('/citas', [], [
            'Origin' => 'http://127.0.0.1:5500',
            'Access-Control-Request-Method' => 'POST',
        ])
            ->assertNoContent()
            ->assertHeader('Access-Control-Allow-Origin', 'http://127.0.0.1:5500')
            ->assertHeader('Access-Control-Allow-Credentials', 'true')
            ->assertHeader('Access-Control-Allow-Methods', 'POST, GET, OPTIONS, PUT, DELETE');
    }
}
