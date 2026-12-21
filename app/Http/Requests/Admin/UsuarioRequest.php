<?php

namespace App\Http\Requests\Admin;

use App\Enums\Perfil;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // conferido pelo middleware 'role:administrador'
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'ativo' => $this->boolean('ativo'),
        ]);
    }

    public function rules(): array
    {
        /** @var User|null $usuario */
        $usuario = $this->route('usuario');

        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($usuario)],
            'perfil' => ['required', Rule::enum(Perfil::class)->only($this->perfisPermitidos($usuario))],
            'ativo' => ['boolean'],
        ];
    }

    /**
     * Regras que dependem de QUEM está editando (proteção contra "trancar" o sistema).
     * Rodam depois das regras básicas.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $usuario = $this->route('usuario');

                // Só interessa quando o administrador edita a si mesmo.
                if (! $usuario || ! $usuario->is($this->user())) {
                    return;
                }

                if (! $this->boolean('ativo')) {
                    $validator->errors()->add('ativo', 'Você não pode desativar o seu próprio acesso.');
                }

                if ($this->input('perfil') !== Perfil::Administrador->value) {
                    $validator->errors()->add('perfil', 'Você não pode remover o seu próprio perfil de Administrador.');
                }
            },
        ];
    }

    /**
     * Perfis que podem ser escolhidos. Para um candidato, o perfil não muda
     * (ele é candidato porque se cadastrou como aluno).
     *
     * @return list<Perfil>
     */
    private function perfisPermitidos(?User $usuario): array
    {
        if ($usuario?->perfil() === Perfil::Candidato) {
            return [Perfil::Candidato];
        }

        return User::perfisInternos();
    }

    public function attributes(): array
    {
        return [
            'name' => 'nome',
            'email' => 'e-mail',
            'perfil' => 'perfil',
            'ativo' => 'situação',
        ];
    }

    public function messages(): array
    {
        return [
            'perfil.enum' => 'Escolha um perfil válido.',
        ];
    }
}
