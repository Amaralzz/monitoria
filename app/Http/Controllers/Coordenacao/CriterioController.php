<?php

namespace App\Http\Controllers\Coordenacao;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coordenacao\CriterioRequest;
use App\Models\Criterio;
use App\Models\GrupoCriterio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CriterioController extends Controller
{
    public function create(GrupoCriterio $grupo): View
    {
        Gate::authorize('update', $grupo->edital);

        return view('coordenacao.criterios.create', ['grupo' => $grupo, 'criterio' => new Criterio]);
    }

    public function store(CriterioRequest $request, GrupoCriterio $grupo): RedirectResponse
    {
        $grupo->criterios()->create($request->validated());

        return redirect()->to(route('editais.show', $grupo->edital).'#criterios')
            ->with('success', 'Critério cadastrado.');
    }

    public function edit(Criterio $criterio): View
    {
        Gate::authorize('update', $criterio->grupo->edital);

        return view('coordenacao.criterios.edit', compact('criterio'));
    }

    public function update(CriterioRequest $request, Criterio $criterio): RedirectResponse
    {
        $criterio->update($request->validated());

        return redirect()->to(route('editais.show', $criterio->grupo->edital).'#criterios')
            ->with('success', 'Critério atualizado.');
    }

    public function destroy(Criterio $criterio): RedirectResponse
    {
        Gate::authorize('update', $criterio->grupo->edital);

        $criterio->delete();

        return redirect()->to(route('editais.show', $criterio->grupo->edital).'#criterios')
            ->with('success', 'Critério removido.');
    }
}
