<?php

namespace App\Http\Controllers;

use App\Models\Partida;
use App\Services\MapaService;
use Illuminate\Http\JsonResponse;

class MapaController extends Controller
{
    // GET /api/partidas/{partida}/mapa
    public function show(Partida $partida, MapaService $mapa): JsonResponse
    {
        return response()->json($mapa->obtener($partida));
    }
}
