<?php

namespace App\Http\Controllers;

use App\Models\Reto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RetoController extends Controller
{
    // GET /api/retos?tema=bucles&nivel=3&dificultad=2
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tema'       => 'nullable|string|max:50',
            'nivel'      => 'nullable|integer|min:1|max:5',
            'dificultad' => 'nullable|integer|min:1|max:3',
            'tipo'       => 'nullable|string|in:completar,predecir,corregir_indice,corregir_if',
        ]);

        $retos = Reto::query()
            ->when($validated['tema'] ?? null, fn ($q, $tema) => $q->where('tema', $tema))
            ->when($validated['nivel'] ?? null, fn ($q, $nivel) => $q->where('nivel', $nivel))
            ->when($validated['dificultad'] ?? null, fn ($q, $dificultad) => $q->where('dificultad', $dificultad))
            ->when($validated['tipo'] ?? null, fn ($q, $tipo) => $q->where('tipo', $tipo))
            ->orderBy('nivel')
            ->orderBy('id')
            ->get();

        return response()->json($retos);
    }

    // POST /api/retos
    public function store(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'nivel'              => 'required|integer|min:1|max:5',
            'tipo'               => 'required|string|in:completar,predecir,corregir_indice,corregir_if',
            'tema'               => 'required|string|max:50',
            'dificultad'         => 'required|integer|min:1|max:3',
            'enunciado'          => 'required|string',
            'codigo'             => 'nullable|string',
            'respuesta_correcta' => 'required|string',
            'pista'              => 'nullable|string',
        ]);

        $reto = Reto::create($validatedData)->refresh();

        return response()->json(
            $reto->makeVisible(['respuesta_correcta', 'pista']),
            201
        );
    }

    // PUT /api/retos/{reto}
    public function update(Request $request, Reto $reto): JsonResponse
    {
        $validatedData = $request->validate([
            'nivel'              => 'sometimes|required|integer|min:1|max:5',
            'tipo'               => 'sometimes|required|string|in:completar,predecir,corregir_indice,corregir_if',
            'tema'               => 'sometimes|required|string|max:50',
            'dificultad'         => 'sometimes|required|integer|min:1|max:3',
            'enunciado'          => 'sometimes|required|string',
            'codigo'             => 'nullable|string',
            'respuesta_correcta' => 'sometimes|required|string',
            'pista'              => 'nullable|string',
        ]);

        $reto->update($validatedData);

        return response()->json(
            $reto->refresh()->makeVisible(['respuesta_correcta', 'pista'])
        );
    }
}