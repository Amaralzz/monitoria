<?php

namespace App\Models;

use Database\Factories\CursoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nome', 'sigla', 'ativo'])]
class Curso extends Model
{
    /** @use HasFactory<CursoFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
        ];
    }

    /** Um curso TEM MUITAS disciplinas. */
    public function disciplinas(): HasMany
    {
        return $this->hasMany(Disciplina::class);
    }

    /** Uso: Curso::ativos()->get() */
    public function scopeAtivos(Builder $query): void
    {
        $query->where('ativo', true);
    }

    /** Uso: Curso::busca('sistemas')->get(). Procura no nome ou na sigla. */
    public function scopeBusca(Builder $query, ?string $termo): void
    {
        $termo = trim((string) $termo);

        if ($termo === '') {
            return;
        }

        $query->where(function (Builder $q) use ($termo) {
            $q->where('nome', 'like', "%{$termo}%")
                ->orWhere('sigla', 'like', "%{$termo}%");
        });
    }
}
