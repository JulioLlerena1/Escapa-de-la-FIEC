<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CandadoController;
use App\Http\Controllers\MapaController;
use App\Http\Controllers\PartidaController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\RetoController;

Route::post('/partidas', [PartidaController::class, 'store']);
Route::put('/partidas/{partida}', [PartidaController::class, 'update']);
Route::post('/partidas/{partida}/finalizar', [PartidaController::class, 'finalizar']);
Route::post('/partidas/{partida}/retos/{reto}/resolver', [CandadoController::class, 'resolver']);
Route::get('/partidas/{partida}/mapa', [MapaController::class, 'show']);

Route::get('/ranking', [RankingController::class, 'index']);

Route::get('/retos', [RetoController::class, 'index']);
Route::post('/retos', [RetoController::class, 'store']);
Route::put('/retos/{reto}', [RetoController::class, 'update']);