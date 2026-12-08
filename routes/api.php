<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartidaController;

Route::post('/partidas', [PartidaController::class, 'store']);
Route::put('/partidas/{partida}', [PartidaController::class, 'update']);
Route::post('/partidas/{partida}/finalizar', [PartidaController::class, 'finalizar']);