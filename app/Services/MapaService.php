<?php

namespace App\Services;

use App\Models\Partida;
use Illuminate\Support\Collection;

class MapaService
{
    private const PUERTAS = [
        1 => 'Laboratorio',
        2 => 'Pasillo',
        3 => 'Escaleras',
        4 => 'Bloque',
        5 => 'Garita',
    ];

    private const ESTRELLAS_MAXIMAS = 3;

    public function obtener(Partida $partida): array
    {
        $intentosPorNivel = $partida->intentos()->with('reto')->get()->groupBy('reto.nivel');

        $puertas = collect(self::PUERTAS)->map(
            fn (string $nombre, int $nivel) => $this->puerta($partida, $nivel, $nombre, $intentosPorNivel->get($nivel, collect())),
        )->values();

        return [
            'jugador' => $partida->jugador,
            'estado' => $partida->estado,
            'vidas' => $partida->vidas,
            'puntaje' => $partida->puntaje,
            'puertas_abiertas' => $puertas->where('estado', 'abierta')->count(),
            'total_puertas' => count(self::PUERTAS),
            'puertas' => $puertas->all(),
        ];
    }

    private function puerta(Partida $partida, int $nivel, string $nombre, Collection $intentos): array
    {
        $resuelta = $intentos->contains('es_correcto', true);
        $fallos = $intentos->where('es_correcto', false)->count();

        return [
            'nivel' => $nivel,
            'nombre' => $nombre,
            'estado' => match (true) {
                $resuelta || $nivel < $partida->nivel_actual => 'abierta',
                $nivel === $partida->nivel_actual => 'actual',
                default => 'bloqueada',
            },
            // Cada fallo resta una estrella; una puerta resuelta conserva al menos una.
            'estrellas' => $resuelta ? max(1, self::ESTRELLAS_MAXIMAS - $fallos) : 0,
        ];
    }
}
