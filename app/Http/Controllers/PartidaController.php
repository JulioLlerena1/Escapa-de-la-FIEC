<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partida;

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
}
