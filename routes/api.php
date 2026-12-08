<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartidaController;
use App\Http\Controllers\RankingController;

Route::post('/partidas', [PartidaController::class, 'store']);
Route::put('/partidas/{partida}', [PartidaController::class, 'update']);
Route::post('/partidas/{partida}/finalizar', [PartidaController::class, 'finalizar']);

Route::get('/ranking', [RankingController::class, 'index']);