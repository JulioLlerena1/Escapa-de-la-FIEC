<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['partida_id', 'reto_id', 'respuesta', 'es_correcto'])]
class Intento extends Model
{
    public function partida(): BelongsTo
    {
        return $this->belongsTo(Partida::class);
    }

    public function reto(): BelongsTo
    {
        return $this->belongsTo(Reto::class);
    }

    protected function casts(): array
    {
        return ['es_correcto' => 'boolean'];
    }
}
