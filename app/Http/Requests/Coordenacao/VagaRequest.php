<?php

namespace App\Http\Requests\Coordenacao;

use App\Models\Edital;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VagaRequest extends FormRequest
{
    /** O edital desta vaga: vem da rota (cadastro) ou da própria vaga (edição). */
    public function edital(): Edital
    {
        return $this->route('edital') ?? $this->route('vaga')->edital;
    }

    /** Só mexe em vagas de edital que ainda pode ser editado (rascunho). */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->edital());
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['com_bolsa' => $this->boolean('com_bolsa')]);
    }

    public function rules(): array
    {
        $vaga = $this->route('vaga');

        return [
            'disciplina_id' => [
                'required', 'integer',
                // Disciplina ativa (ou a que a vaga já tinha, na edição).
                Rule::exists('disciplinas', 'id')->where(
                    fn (Builder $q) => $q->where('ativo', true)->orWhere('id', $vaga?->disciplina_id)
                ),
                // Uma vaga por disciplina neste edital (regra 10).
                Rule::unique('vagas', 'disciplina_id')->where('edital_id', $this->edital()->id)->ignore($vaga),
            ],
            'quantidade' => ['required', 'integer', 'between:1,99'],
            'com_bolsa' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['disciplina_id' => 'disciplina', 'quantidade' => 'quantidade', 'com_bolsa' => 'bolsa'];
    }

    public function messages(): array
    {
        return [
            'disciplina_id.exists' => 'Escolha uma disciplina ativa.',
            'disciplina_id.unique' => 'Esta disciplina já tem vaga neste edital. Para mais monitores, aumente a quantidade.',
        ];
    }
}
