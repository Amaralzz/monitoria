<?php

namespace App\Models;

use Database\Factories\GrupoCriterioFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nome', 'pontuacao_maxima', 'ordem'])]
class GrupoCriterio extends Model
{
    /** @use HasFactory<GrupoCriterioFactory> */
    use HasFactory;

    /** De novo o plural em inglês: o Laravel procuraria "grupo_criterios". */
    protected $table = 'grupos_criterios';

    protected function casts(): array
    {
        return [
            'pontuacao_maxima' => 'decimal:2',
            'ordem' => 'integer',
        ];
    }

    public function edital(): BelongsTo
    {
        return $this->belongsTo(Edital::class);
    }

    public function criterios(): HasMany
    {
        return $this->hasMany(Criterio::class)->orderBy('id');
    }
}
