<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['partida_id', 'nombre'])]
class Logro extends Model
{
    public function partida(): BelongsTo
    {
        return $this->belongsTo(Partida::class);
    }
}
