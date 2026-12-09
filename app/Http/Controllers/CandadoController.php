<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResolverRetoRequest;
use App\Models\Partida;
use App\Models\Reto;
use App\Services\CandadoService;
use Illuminate\Http\JsonResponse;

class CandadoController extends Controller
{
    // POST /api/partidas/{partida}/retos/{reto}/resolver
    public function resolver(
        ResolverRetoRequest $request,
        Partida $partida,
        Reto $reto,
        CandadoService $candado,
    ): JsonResponse {
        return response()->json(
            $candado->resolver($partida, $reto, $request->validated('respuesta')),
        );
    }
}
