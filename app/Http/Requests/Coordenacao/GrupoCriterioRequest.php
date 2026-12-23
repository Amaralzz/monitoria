<?php

namespace App\Http\Requests\Coordenacao;

use App\Models\Edital;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GrupoCriterioRequest extends FormRequest
{
    public function edital(): Edital
    {
        return $this->route('edital') ?? $this->route('grupo')->edital;
    }

    public function authorize(): bool
    {
        return $this->user()->can('update', $this->edital());
    }

    /** Aceita vírgula: "2,5" vira "2.5" antes de validar (regra 13). */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nome' => trim((string) $this->input('nome')),
            'pontuacao_maxima' => str_replace(',', '.', trim((string) $this->input('pontuacao_maxima'))),
        ]);
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:150'],
            'pontuacao_maxima' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:100'],
            'ordem' => [
                'required', 'integer', 'between:1,50',
                Rule::unique('grupos_criterios', 'ordem')
                    ->where('edital_id', $this->edital()->id)
                    ->ignore($this->route('grupo')),
            ],
        ];
    }

    public function attributes(): array
    {
        return ['nome' => 'nome do grupo', 'pontuacao_maxima' => 'nota máxima', 'ordem' => 'ordem'];
    }

    public function messages(): array
    {
        return [
            'pontuacao_maxima.decimal' => 'Use no máximo 2 casas decimais (ex.: 12,5).',
            'ordem.unique' => 'Já existe um grupo com esta ordem neste edital.',
        ];
    }
}
