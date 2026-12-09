<?php

namespace Tests\Feature;

use App\Models\Partida;
use App\Models\Reto;
use Database\Seeders\RetoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class MapaProgresoTest extends TestCase
{
    use RefreshDatabase;

    private Partida $partida;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RetoSeeder::class);
        $this->partida = Partida::create(['jugador' => 'Julio']);
    }

    public function test_una_partida_nueva_solo_tiene_disponible_la_primera_puerta(): void
    {
        $this->verMapa()->assertExactJson([
            'jugador' => 'Julio',
            'estado' => 'en_curso',
            'vidas' => 3,
            'puntaje' => 0,
            'puertas_abiertas' => 0,
            'total_puertas' => 5,
            'puertas' => [
                ['nivel' => 1, 'nombre' => 'Laboratorio', 'estado' => 'actual', 'estrellas' => 0],
                ['nivel' => 2, 'nombre' => 'Pasillo', 'estado' => 'bloqueada', 'estrellas' => 0],
                ['nivel' => 3, 'nombre' => 'Escaleras', 'estado' => 'bloqueada', 'estrellas' => 0],
                ['nivel' => 4, 'nombre' => 'Bloque', 'estado' => 'bloqueada', 'estrellas' => 0],
                ['nivel' => 5, 'nombre' => 'Garita', 'estado' => 'bloqueada', 'estrellas' => 0],
            ],
        ]);
    }

    public function test_cada_fallo_resta_una_estrella_solo_en_su_puerta(): void
    {
        $this->responder(1, '24');
        $this->responder(2, 'Abierto');
        $this->responder(2, 'Cerrado');
        $this->responder(3, '10');

        $this->verMapa()
            ->assertJson(['vidas' => 1, 'puntaje' => 200, 'puertas_abiertas' => 2])
            ->assertJsonPath('puertas.0.estrellas', 3)
            ->assertJsonPath('puertas.1.estrellas', 2)
            ->assertJsonPath('puertas.2.estado', 'actual')
            ->assertJsonPath('puertas.2.estrellas', 0)
            ->assertJsonPath('puertas.3.estado', 'bloqueada');
    }

    public function test_dos_fallos_dejan_una_estrella(): void
    {
        $this->responder(1, '10');
        $this->responder(1, '12');
        $this->responder(1, '24');

        $this->verMapa()->assertJsonPath('puertas.0.estrellas', 1);
    }

    public function test_al_escapar_todas_las_puertas_quedan_abiertas(): void
    {
        foreach ([1 => '24', 2 => 'Cerrado', 3 => '6', 4 => "7\n8\n10", 5 => '3'] as $nivel => $respuesta) {
            $this->responder($nivel, $respuesta);
        }

        $this->verMapa()
            ->assertJson(['puntaje' => 900, 'puertas_abiertas' => 5])
            ->assertJsonPath('puertas.4.estado', 'abierta');
    }

    public function test_responde_404_si_la_partida_no_existe(): void
    {
        $this->getJson('/api/partidas/999/mapa')->assertNotFound();
    }

    private function verMapa(): TestResponse
    {
        return $this->getJson("/api/partidas/{$this->partida->id}/mapa")->assertOk();
    }

    private function responder(int $nivel, string $respuesta): void
    {
        $reto = Reto::where('nivel', $nivel)->firstOrFail();

        $this->postJson(
            "/api/partidas/{$this->partida->id}/retos/{$reto->id}/resolver",
            ['respuesta' => $respuesta],
        )->assertOk();
    }
}
