<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nivel', 'tipo', 'tema', 'dificultad', 'enunciado', 'codigo', 'respuesta_correcta', 'pista'])]
#[Hidden(['respuesta_correcta', 'pista'])]
class Reto extends Model
{
    public function intentos(): HasMany
    {
        return $this->hasMany(Intento::class);
    }
}
