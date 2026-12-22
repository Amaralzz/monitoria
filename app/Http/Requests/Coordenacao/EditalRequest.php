<?php

namespace App\Http\Requests\Coordenacao;

use App\Models\Edital;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class EditalRequest extends FormRequest
{
    /** Formato brasileiro das datas no formulário: 01/03/2027 08:00 (hora de 0 a 23). */
    public const FORMATO_DATA = 'd/m/Y H:i';

    /**
     * Na EDIÇÃO, pergunta à Policy se este edital ainda pode ser editado.
     * No cadastro, basta o middleware da rota.
     */
    public function authorize(): bool
    {
        $edital = $this->route('edital');

        return $edital === null || $this->user()->can('update', $edital);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'numero' => trim((string) $this->input('numero')),
            'titulo' => trim((string) $this->input('titulo')),
            'descricao' => trim((string) $this->input('descricao')) ?: null,
        ]);
    }

    public function rules(): array
    {
        // Atalho para não repetir 'required' e o formato em todas as 8 datas.
        $data = ['required', 'date_format:'.self::FORMATO_DATA];

        return [
            'numero' => [
                'required', 'string', 'regex:/^\d{3}\/\d{4}$/',
                Rule::unique('editais', 'numero')->ignore($this->route('edital')),
            ],
            'titulo' => ['required', 'string', 'max:200'],
            'descricao' => ['nullable', 'string', 'max:5000'],

            // As datas, em ordem. Cada uma depende da anterior. Como os campos têm
            // date_format, o Laravel compara as datas lendo esse mesmo formato.
            'inscricao_inicio' => $data,
            'inscricao_fim' => [...$data, 'after:inscricao_inicio'],
            'avaliacao_inicio' => [...$data, 'after_or_equal:inscricao_fim'],
            'avaliacao_fim' => [...$data, 'after:avaliacao_inicio'],
            'resultado_preliminar_em' => [...$data, 'after_or_equal:avaliacao_fim'],
            'recurso_inicio' => [...$data, 'after_or_equal:resultado_preliminar_em'],
            'recurso_fim' => [...$data, 'after:recurso_inicio'],
            'resultado_final_em' => [...$data, 'after_or_equal:recurso_fim'],
        ];
    }

    /**
     * Os dados validados, prontos para gravar: as datas saem do formato
     * brasileiro (01/03/2027 08:00) e viram objetos de data.
     */
    public function dadosParaSalvar(): array
    {
        $dados = $this->validated();

        foreach (array_keys(Edital::CALENDARIO) as $campo) {
            $dados[$campo] = Carbon::createFromFormat(self::FORMATO_DATA, $dados[$campo]);
        }

        return $dados;
    }

    public function attributes(): array
    {
        // Nos erros, ":date" vira o nome do outro campo. Ex.: "O campo Fim das inscrições
        // deve ser uma data posterior a Início das inscrições."
        return [
            'numero' => 'número',
            'titulo' => 'título',
            'descricao' => 'descrição',
        ] + Edital::CALENDARIO;
    }

    public function messages(): array
    {
        return [
            'numero.regex' => 'Use o formato 001/2027 (três dígitos, barra, ano).',
            'numero.unique' => 'Já existe um edital com este número.',
            // O * vale para qualquer campo: uma mensagem só para as 8 datas.
            '*.date_format' => 'Use o formato dd/mm/aaaa hh:mm, com hora de 0 a 23 (ex.: 01/03/2027 08:00).',
        ];
    }
}
