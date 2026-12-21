<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CursoRequest extends FormRequest
{
    /**
     * Quem pode enviar este formulário. A permissão já é conferida pelo
     * middleware 'role:administrador' na rota, por isso aqui é true.
     */
    public function authorize(): bool
    {
        return true;
    }

    /** Arruma os dados ANTES de validar: tira espaços e põe a sigla em maiúsculas. */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nome' => trim((string) $this->input('nome')),
            'sigla' => mb_strtoupper(trim((string) $this->input('sigla'))),
            'ativo' => $this->boolean('ativo'),
        ]);
    }

    public function rules(): array
    {
        // Na edição, o próprio curso não conta como "repetido".
        $curso = $this->route('curso');

        return [
            'nome' => ['required', 'string', 'max:150', Rule::unique('cursos', 'nome')->ignore($curso)],
            'sigla' => ['required', 'string', 'max:20', Rule::unique('cursos', 'sigla')->ignore($curso)],
            'ativo' => ['boolean'],
        ];
    }

    /** Nomes dos campos nas mensagens de erro. */
    public function attributes(): array
    {
        return [
            'nome' => 'nome do curso',
            'sigla' => 'sigla',
            'ativo' => 'situação',
        ];
    }
}
