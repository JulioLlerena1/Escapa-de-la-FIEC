<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partida;

class PartidaController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'jugador' => 'required|string|max:50',
        ]);

        $partida = Partida::create($validatedData)->refresh();

        return response()->json($partida, 201);
    }
}
