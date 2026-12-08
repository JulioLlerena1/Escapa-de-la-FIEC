<?php

namespace App\Http\Controllers;

use App\Models\Partida;
use Illuminate\Http\Request;

class RankingController extends Controller
{
    // GET /api/ranking?partida_id=3
    public function index(Request $request)
    {
        $request->validate([
            'partida_id' => 'nullable|integer',
        ]);

        $partidaId = $request->query('partida_id');

        $top = Partida::where('estado', 'ganada')
            ->orderByDesc('puntaje')
            ->orderBy('tiempo_segundos')
            ->orderBy('id')
            ->limit(10)
            ->get(['id', 'jugador', 'puntaje', 'tiempo_segundos'])
            ->map(fn ($p, $i) => [
                'posicion'        => $i + 1,
                'partida_id'      => $p->id,
                'jugador'         => $p->jugador,
                'puntaje'         => $p->puntaje,
                'tiempo_segundos' => $p->tiempo_segundos,
                'es_jugador'      => $partidaId !== null && $p->id == $partidaId,
            ]);

        // Posición del jugador aunque no esté en el top 10
        $jugador = null;

        if ($partidaId !== null) {
            $p = Partida::where('id', $partidaId)->where('estado', 'ganada')->first();

            if ($p) {
                $mejores = Partida::where('estado', 'ganada')
                    ->where(function ($q) use ($p) {
                        $q->where('puntaje', '>', $p->puntaje)
                          ->orWhere(function ($q2) use ($p) {
                              $q2->where('puntaje', $p->puntaje)
                                 ->where('tiempo_segundos', '<', $p->tiempo_segundos);
                          })
                          ->orWhere(function ($q2) use ($p) {
                              $q2->where('puntaje', $p->puntaje)
                                 ->where('tiempo_segundos', $p->tiempo_segundos)
                                 ->where('id', '<', $p->id);
                          });
                    })
                    ->count();

                $jugador = [
                    'posicion'        => $mejores + 1,
                    'partida_id'      => $p->id,
                    'jugador'         => $p->jugador,
                    'puntaje'         => $p->puntaje,
                    'tiempo_segundos' => $p->tiempo_segundos,
                ];
            }
        }

        return response()->json([
            'ranking' => $top,
            'jugador' => $jugador,
        ]);
    }
}