<?php

namespace App\Models;

use Database\Factories\DisciplinaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['curso_id', 'codigo', 'nome', 'periodo', 'ativo'])]
class Disciplina extends Model
{
    /** @use HasFactory<DisciplinaFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
            'periodo' => 'integer',
        ];
    }

    /** Uma disciplina PERTENCE A um curso. */
    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class);
    }

    public function scopeAtivas(Builder $query): void
    {
        $query->where('ativo', true);
    }

    /** Procura no nome ou no código. */
    public function scopeBusca(Builder $query, ?string $termo): void
    {
        $termo = trim((string) $termo);

        if ($termo === '') {
            return;
        }

        $query->where(function (Builder $q) use ($termo) {
            $q->where('nome', 'like', "%{$termo}%")
                ->orWhere('codigo', 'like', "%{$termo}%");
        });
    }
}
