<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['jugador', 'nivel_actual', 'vidas', 'puntaje', 'tiempo_segundos', 'estado'])]
class Partida extends Model
{
    public function intentos(): HasMany
    {
        return $this->hasMany(Intento::class);
    }

    public function logros(): HasMany
    {
        return $this->hasMany(Logro::class);
    }
}
