<?php

namespace Tests\Feature;

use App\Models\Partida;
use App\Models\Reto;
use Database\Seeders\RetoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ResolverCandadoTest extends TestCase
{
    use RefreshDatabase;

    private Partida $partida;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RetoSeeder::class);
        $this->partida = Partida::create(['jugador' => 'Julio']);
    }

    public function test_devuelve_el_resultado_de_una_respuesta_correcta(): void
    {
        $this->enviarRespuesta(1, '24')
            ->assertOk()
            ->assertExactJson([
                'correcto' => true,
                'mensaje' => '¡Puerta abierta!',
                'vidas' => 3,
                'puntaje' => 100,
                'nivel_actual' => 2,
                'escapo' => false,
                'sin_vidas' => false,
            ]);
    }

    public function test_devuelve_el_resultado_de_una_respuesta_incorrecta(): void
    {
        $this->enviarRespuesta(1, '10')
            ->assertOk()
            ->assertJson(['correcto' => false, 'vidas' => 2, 'nivel_actual' => 1]);
    }

    public function test_rechaza_una_respuesta_vacia_sin_quitar_vidas(): void
    {
        $this->enviarRespuesta(1, '')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('respuesta');

        $this->assertSame(3, $this->partida->fresh()->vidas);
        $this->assertDatabaseEmpty('intentos');
    }

    public function test_rechaza_una_puerta_bloqueada(): void
    {
        $this->enviarRespuesta(2, 'Cerrado')
            ->assertConflict()
            ->assertJsonPath('message', 'Este reto no corresponde a la puerta actual.');
    }

    public function test_responde_404_si_el_reto_no_existe(): void
    {
        $this->postJson("/api/partidas/{$this->partida->id}/retos/999/resolver", ['respuesta' => '24'])
            ->assertNotFound();
    }

    public function test_permite_escapar_y_finalizar_la_partida(): void
    {
        foreach ([1 => '24', 2 => 'Cerrado', 3 => '6', 4 => "7\n8\n10"] as $nivel => $respuesta) {
            $this->enviarRespuesta($nivel, $respuesta)->assertJson(['correcto' => true, 'escapo' => false]);
        }

        $puntaje = $this->enviarRespuesta(5, '3')
            ->assertJson(['escapo' => true, 'puntaje' => 900])
            ->json('puntaje');

        $this->postJson("/api/partidas/{$this->partida->id}/finalizar", [
            'estado' => 'ganada',
            'puntaje' => $puntaje,
            'tiempo_segundos' => 600,
        ])->assertOk()->assertJson(['estado' => 'ganada', 'puntaje' => 900]);
    }

    private function enviarRespuesta(int $nivel, string $respuesta): TestResponse
    {
        $reto = Reto::where('nivel', $nivel)->firstOrFail();

        return $this->postJson(
            "/api/partidas/{$this->partida->id}/retos/{$reto->id}/resolver",
            ['respuesta' => $respuesta],
        );
    }
}
