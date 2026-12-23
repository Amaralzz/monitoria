<?php

namespace App\Http\Requests\Coordenacao;

use App\Models\GrupoCriterio;
use Illuminate\Foundation\Http\FormRequest;

class CriterioRequest extends FormRequest
{
    public function grupo(): GrupoCriterio
    {
        return $this->route('grupo') ?? $this->route('criterio')->grupo;
    }

    public function authorize(): bool
    {
        return $this->user()->can('update', $this->grupo()->edital);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nome' => trim((string) $this->input('nome')),
            'pontuacao_maxima' => str_replace(',', '.', trim((string) $this->input('pontuacao_maxima'))),
            'orientacao' => trim((string) $this->input('orientacao')) ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:150'],
            // Pode passar do teto do grupo: o grupo "corta" no máximo dele (teto por grupo).
            'pontuacao_maxima' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:100'],
            'orientacao' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return ['nome' => 'nome do critério', 'pontuacao_maxima' => 'nota máxima', 'orientacao' => 'orientação'];
    }

    public function messages(): array
    {
        return ['pontuacao_maxima.decimal' => 'Use no máximo 2 casas decimais (ex.: 12,5).'];
    }
}
