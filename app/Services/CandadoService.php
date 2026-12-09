<?php

namespace App\Services;

use App\Models\Partida;
use App\Models\Reto;
use Illuminate\Support\Facades\DB;

class CandadoService
{
    private const ULTIMO_NIVEL = 5;

    private const PUNTOS_POR_DIFICULTAD = 100;

    /**
     * Revisa la respuesta, guarda el intento y actualiza la partida.
     * El estado no cambia aquí: la partida se cierra en PartidaController::finalizar.
     */
    public function resolver(Partida $partida, Reto $reto, string $respuesta): array
    {
        return DB::transaction(function () use ($partida, $reto, $respuesta) {
            // Bloquea la fila para que dos envíos simultáneos no cuenten doble.
            $partida = Partida::lockForUpdate()->findOrFail($partida->id);

            $this->validarIntento($partida, $reto);

            $esCorrecto = $this->normalizar($respuesta) === $this->normalizar($reto->respuesta_correcta);

            $partida->intentos()->create([
                'reto_id' => $reto->id,
                'respuesta' => $respuesta,
                'es_correcto' => $esCorrecto,
            ]);

            if ($esCorrecto) {
                $partida->puntaje += $reto->dificultad * self::PUNTOS_POR_DIFICULTAD;
                $partida->nivel_actual = min($reto->nivel + 1, self::ULTIMO_NIVEL);
            } else {
                $partida->vidas--;
            }

            $partida->save();

            return [
                'correcto' => $esCorrecto,
                'mensaje' => $esCorrecto ? '¡Puerta abierta!' : 'Respuesta incorrecta. Pierdes una vida.',
                'vidas' => $partida->vidas,
                'puntaje' => $partida->puntaje,
                'nivel_actual' => $partida->nivel_actual,
                'escapo' => $esCorrecto && $reto->nivel === self::ULTIMO_NIVEL,
                'sin_vidas' => $partida->vidas === 0,
            ];
        });
    }

    private function validarIntento(Partida $partida, Reto $reto): void
    {
        abort_if($partida->estado !== 'en_curso', 409, 'La partida ya finalizó.');
        abort_if($partida->vidas === 0, 409, 'No te quedan vidas.');
        abort_if($partida->nivel_actual !== $reto->nivel, 409, 'Este reto no corresponde a la puerta actual.');

        $puertaAbierta = $partida->intentos()
            ->where('es_correcto', true)
            ->whereRelation('reto', 'nivel', $reto->nivel)
            ->exists();

        abort_if($puertaAbierta, 409, 'Esta puerta ya está abierta.');
    }

    /**
     * Ignora diferencias de saltos de línea y espacios al final de cada línea.
     */
    private function normalizar(string $texto): string
    {
        $lineas = explode("\n", str_replace(["\r\n", "\r"], "\n", $texto));

        return trim(implode("\n", array_map('rtrim', $lineas)));
    }
}
