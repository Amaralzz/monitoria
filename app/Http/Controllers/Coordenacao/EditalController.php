<?php

namespace App\Http\Controllers\Coordenacao;

use App\Enums\StatusEdital;
use App\Http\Controllers\Controller;
use App\Http\Requests\Coordenacao\EditalRequest;
use App\Models\Edital;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class EditalController extends Controller
{
    public function index(Request $request): View
    {
        $status = StatusEdital::tryFrom((string) $request->query('status'));

        $editais = Edital::query()
            ->busca($request->query('busca'))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('inscricao_inicio')
            ->paginate(15)
            ->withQueryString();

        return view('coordenacao.editais.index', compact('editais'));
    }

    public function create(): View
    {
        return view('coordenacao.editais.create', ['edital' => new Edital]);
    }

    public function store(EditalRequest $request): RedirectResponse
    {
        $edital = new Edital($request->dadosParaSalvar());
        $edital->status = StatusEdital::Rascunho; // todo edital nasce rascunho (regra 4)
        $edital->criado_por = $request->user()->id;
        $edital->save();

        return redirect()->route('editais.show', $edital)
            ->with('success', 'Edital cadastrado como rascunho.');
    }

    public function show(Edital $edital): View
    {
        $edital->load('criador');

        return view('coordenacao.editais.show', compact('edital'));
    }

    public function edit(Edital $edital): View
    {
        Gate::authorize('update', $edital); // publicado → 403

        return view('coordenacao.editais.edit', compact('edital'));
    }

    public function update(EditalRequest $request, Edital $edital): RedirectResponse
    {
        // A permissão já foi conferida no authorize() do EditalRequest.
        $edital->update($request->dadosParaSalvar());

        return redirect()->route('editais.show', $edital)
            ->with('success', 'Edital atualizado com sucesso.');
    }

    public function destroy(Edital $edital): RedirectResponse
    {
        Gate::authorize('delete', $edital);

        $edital->delete();

        return redirect()->route('editais.index')
            ->with('success', "Edital {$edital->numero} excluído.");
    }
}
