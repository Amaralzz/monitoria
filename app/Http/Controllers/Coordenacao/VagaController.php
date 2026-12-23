<?php

namespace App\Http\Controllers\Coordenacao;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coordenacao\VagaRequest;
use App\Models\Disciplina;
use App\Models\Edital;
use App\Models\Vaga;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class VagaController extends Controller
{
    public function create(Edital $edital): View
    {
        Gate::authorize('update', $edital);

        return view('coordenacao.vagas.create', [
            'edital' => $edital,
            'vaga' => new Vaga(['quantidade' => 1, 'com_bolsa' => false]),
            'disciplinas' => self::disciplinasParaEscolha(),
        ]);
    }

    public function store(VagaRequest $request, Edital $edital): RedirectResponse
    {
        // Criar "pela relação" já preenche o edital_id sozinho.
        $edital->vagas()->create($request->validated());

        return redirect()->to(route('editais.show', $edital).'#vagas')
            ->with('success', 'Vaga cadastrada.');
    }

    public function edit(Vaga $vaga): View
    {
        Gate::authorize('update', $vaga->edital);

        return view('coordenacao.vagas.edit', [
            'vaga' => $vaga,
            'disciplinas' => self::disciplinasParaEscolha($vaga->disciplina_id),
        ]);
    }

    public function update(VagaRequest $request, Vaga $vaga): RedirectResponse
    {
        $vaga->update($request->validated());

        return redirect()->to(route('editais.show', $vaga->edital).'#vagas')
            ->with('success', 'Vaga atualizada.');
    }

    public function destroy(Vaga $vaga): RedirectResponse
    {
        Gate::authorize('update', $vaga->edital);

        $vaga->delete();

        return redirect()->to(route('editais.show', $vaga->edital).'#vagas')
            ->with('success', 'Vaga removida.');
    }

    /** Disciplinas ativas, com o curso (para mostrar "SI — Banco de Dados"), mais a atual. */
    public static function disciplinasParaEscolha(?int $atual = null)
    {
        return Disciplina::query()
            ->with('curso')
            ->where(fn ($q) => $q->where('ativo', true)->orWhere('id', $atual))
            ->orderBy('nome')
            ->get();
    }
}
