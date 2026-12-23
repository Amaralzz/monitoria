<?php

namespace App\Http\Controllers\Coordenacao;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coordenacao\GrupoCriterioRequest;
use App\Models\Edital;
use App\Models\GrupoCriterio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class GrupoCriterioController extends Controller
{
    public function create(Edital $edital): View
    {
        Gate::authorize('update', $edital);

        // Sugere a próxima ordem livre: se já há os grupos 1 e 2, sugere 3.
        $proximaOrdem = (int) $edital->gruposCriterios()->max('ordem') + 1;

        return view('coordenacao.grupos.create', [
            'edital' => $edital,
            'grupo' => new GrupoCriterio(['ordem' => $proximaOrdem]),
        ]);
    }

    public function store(GrupoCriterioRequest $request, Edital $edital): RedirectResponse
    {
        $edital->gruposCriterios()->create($request->validated());

        return redirect()->to(route('editais.show', $edital).'#criterios')
            ->with('success', 'Grupo de critérios cadastrado.');
    }

    public function edit(GrupoCriterio $grupo): View
    {
        Gate::authorize('update', $grupo->edital);

        return view('coordenacao.grupos.edit', compact('grupo'));
    }

    public function update(GrupoCriterioRequest $request, GrupoCriterio $grupo): RedirectResponse
    {
        $grupo->update($request->validated());

        return redirect()->to(route('editais.show', $grupo->edital).'#criterios')
            ->with('success', 'Grupo atualizado.');
    }

    public function destroy(GrupoCriterio $grupo): RedirectResponse
    {
        Gate::authorize('update', $grupo->edital);

        $grupo->delete(); // os critérios do grupo vão junto (cascadeOnDelete na migration)

        return redirect()->to(route('editais.show', $grupo->edital).'#criterios')
            ->with('success', 'Grupo removido, com os critérios dele.');
    }
}
