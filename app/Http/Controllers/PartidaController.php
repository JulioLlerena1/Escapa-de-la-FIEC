<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partida;
use Illuminate\Support\Facades\DB;

class PartidaController extends Controller
{
    // POST /api/partidas
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'jugador' => 'required|string|max:50',
        ]);

        $partida = Partida::create($validatedData)->refresh();

        return response()->json($partida, 201);
    }

    // PUT /api/partidas/{partida}
    public function update(Request $request, Partida $partida)
    {
        if ($partida->estado !== 'en_curso') {
            return response()->json(['message' => 'La partida ya finalizó.'], 409);
        }

        $validatedData = $request->validate([
            'nivel_actual'    => 'required|integer|min:1|max:5',
            'vidas'           => 'required|integer|min:0|max:3',
            'tiempo_segundos' => 'required|integer|min:0',
        ]);

        $partida->update($validatedData);

        return response()->json($partida->refresh());
    }

    // POST /api/partidas/{partida}/finalizar
    public function finalizar(Request $request, Partida $partida)
    {
        if ($partida->estado !== 'en_curso') {
            return response()->json(['message' => 'La partida ya finalizó.'], 409);
        }

        $validatedData = $request->validate([
            'estado'          => 'required|in:ganada,perdida',
            'puntaje'         => 'required|integer|min:0',
            'tiempo_segundos' => 'required|integer|min:0',
            'logros'          => 'sometimes|array',
            'logros.*'        => 'string|max:50',
        ]);

        DB::transaction(function () use ($partida, $validatedData) {
            $partida->update([
                'estado'          => $validatedData['estado'],
                'puntaje'         => $validatedData['puntaje'],
                'tiempo_segundos' => $validatedData['tiempo_segundos'],
            ]);

            foreach (array_unique($validatedData['logros'] ?? []) as $nombre) {
                $partida->logros()->firstOrCreate(['nombre' => $nombre]);
            }
        });

        return response()->json($partida->refresh()->load('logros'));
    }
}
