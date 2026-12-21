<?php

namespace App\Http\Requests\Admin;

use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DisciplinaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // conferido pelo middleware 'role:administrador'
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'codigo' => mb_strtoupper(trim((string) $this->input('codigo'))),
            'nome' => trim((string) $this->input('nome')),
            'periodo' => $this->filled('periodo') ? $this->input('periodo') : null,
            'ativo' => $this->boolean('ativo'),
        ]);
    }

    public function rules(): array
    {
        $disciplina = $this->route('disciplina');
        $cursoAtual = $disciplina?->curso_id;

        return [
            // O curso precisa existir e estar ATIVO. Exceção: na edição, pode manter
            // o curso que a disciplina já tinha, mesmo que ele tenha sido desativado.
            'curso_id' => [
                'required',
                'integer',
                Rule::exists('cursos', 'id')->where(
                    fn (Builder $q) => $q->where('ativo', true)->orWhere('id', $cursoAtual)
                ),
            ],
            'codigo' => [
                'required', 'string', 'max:20',
                Rule::unique('disciplinas', 'codigo')
                    ->where('curso_id', $this->input('curso_id'))
                    ->ignore($disciplina),
            ],
            'nome' => ['required', 'string', 'max:150'],
            'periodo' => ['nullable', 'integer', 'between:1,12'],
            'ativo' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'curso_id' => 'curso',
            'codigo' => 'código',
            'nome' => 'nome da disciplina',
            'periodo' => 'período',
            'ativo' => 'situação',
        ];
    }

    public function messages(): array
    {
        return [
            'curso_id.exists' => 'Escolha um curso ativo.',
            'codigo.unique' => 'Já existe uma disciplina com este código neste curso.',
        ];
    }
}
