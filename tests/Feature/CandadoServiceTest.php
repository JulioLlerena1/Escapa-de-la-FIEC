<?php

namespace Tests\Feature;

use App\Models\Partida;
use App\Models\Reto;
use App\Services\CandadoService;
use Database\Seeders\RetoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class CandadoServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RetoSeeder::class);
    }

    public function test_respuesta_correcta_abre_la_siguiente_puerta(): void
    {
        $partida = $this->crearPartida();

        $resultado = $this->resolver($partida, 1, '24');

        $this->assertTrue($resultado['correcto']);
        $this->assertFalse($resultado['escapo']);
        $this->assertDatabaseHas('partidas', ['id' => $partida->id, 'nivel_actual' => 2, 'vidas' => 3, 'puntaje' => 100]);
        $this->assertDatabaseHas('intentos', ['partida_id' => $partida->id, 'es_correcto' => true]);
    }

    public function test_respuesta_incorrecta_quita_una_vida(): void
    {
        $partida = $this->crearPartida();

        $resultado = $this->resolver($partida, 1, '10');

        $this->assertFalse($resultado['correcto']);
        $this->assertDatabaseHas('partidas', ['id' => $partida->id, 'nivel_actual' => 1, 'vidas' => 2, 'puntaje' => 0]);
        $this->assertDatabaseHas('intentos', ['partida_id' => $partida->id, 'es_correcto' => false]);
    }

    public function test_ignora_saltos_de_linea_y_espacios_finales(): void
    {
        $partida = $this->crearPartida(['nivel_actual' => 4]);

        $this->assertTrue($this->resolver($partida, 4, "7 \r\n8\r\n10\r\n")['correcto']);
    }

    public function test_perder_la_ultima_vida_no_cierra_la_partida(): void
    {
        $partida = $this->crearPartida(['vidas' => 1]);

        $this->assertTrue($this->resolver($partida, 1, '10')['sin_vidas']);
        $this->assertSame('en_curso', $partida->fresh()->estado);
        $this->assertIntentoRechazado($partida, 1, '24');
    }

    public function test_la_ultima_puerta_permite_escapar_una_sola_vez(): void
    {
        $partida = $this->crearPartida(['nivel_actual' => 5]);

        $this->assertTrue($this->resolver($partida, 5, '3')['escapo']);
        $this->assertIntentoRechazado($partida, 5, '3');
        $this->assertSame(300, $partida->fresh()->puntaje);
    }

    public function test_rechaza_una_puerta_bloqueada(): void
    {
        $this->assertIntentoRechazado($this->crearPartida(), 2, 'Cerrado');
    }

    public function test_rechaza_una_partida_finalizada(): void
    {
        $this->assertIntentoRechazado($this->crearPartida(['estado' => 'ganada']), 1, '24');
    }

    private function crearPartida(array $datos = []): Partida
    {
        return Partida::create(['jugador' => 'Julio', ...$datos]);
    }

    private function resolver(Partida $partida, int $nivel, string $respuesta): array
    {
        $reto = Reto::where('nivel', $nivel)->firstOrFail();

        return app(CandadoService::class)->resolver($partida, $reto, $respuesta);
    }

    private function assertIntentoRechazado(Partida $partida, int $nivel, string $respuesta): void
    {
        $intentos = $partida->intentos()->count();

        try {
            $this->resolver($partida, $nivel, $respuesta);
        } catch (HttpException $e) {
            $this->assertSame(409, $e->getStatusCode());
            $this->assertSame($intentos, $partida->intentos()->count());

            return;
        }

        $this->fail('El intento debió ser rechazado.');
    }
}
