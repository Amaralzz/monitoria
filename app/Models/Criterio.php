<?php

namespace App\Models;

use Database\Factories\CriterioFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['nome', 'pontuacao_maxima', 'orientacao'])]
class Criterio extends Model
{
    /** @use HasFactory<CriterioFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'pontuacao_maxima' => 'decimal:2',
        ];
    }

    public function grupo(): BelongsTo
    {
        return $this->belongsTo(GrupoCriterio::class, 'grupo_criterio_id');
    }
}
