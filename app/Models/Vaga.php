<?php

namespace App\Models;

use Database\Factories\VagaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['disciplina_id', 'quantidade', 'com_bolsa'])]
class Vaga extends Model
{
    /** @use HasFactory<VagaFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'quantidade' => 'integer',
            'com_bolsa' => 'boolean',
        ];
    }

    public function edital(): BelongsTo
    {
        return $this->belongsTo(Edital::class);
    }

    public function disciplina(): BelongsTo
    {
        return $this->belongsTo(Disciplina::class);
    }
}
