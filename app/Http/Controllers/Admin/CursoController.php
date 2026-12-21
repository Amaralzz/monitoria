<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CursoRequest;
use App\Models\Curso;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class CursoController extends Controller
{
    public function index(Request $request): View
    {
        $cursos = Curso::query()
            ->busca($request->query('busca'))
            ->withCount('disciplinas') // conta as disciplinas numa consulta só
            ->orderBy('nome')
            ->paginate(15)
            ->withQueryString(); // mantém a busca ao trocar de página

        return view('admin.cursos.index', compact('cursos'));
    }

    public function create(): View
    {
        return view('admin.cursos.create', ['curso' => new Curso(['ativo' => true])]);
    }

    public function store(CursoRequest $request): RedirectResponse
    {
        Curso::create($request->validated());

        return redirect()->route('admin.cursos.index')
            ->with('success', 'Curso cadastrado com sucesso.');
    }

    public function edit(Curso $curso): View
    {
        return view('admin.cursos.edit', compact('curso'));
    }

    public function update(CursoRequest $request, Curso $curso): RedirectResponse
    {
        $curso->update($request->validated());

        return redirect()->route('admin.cursos.index')
            ->with('success', 'Curso atualizado com sucesso.');
    }

    public function destroy(Curso $curso): RedirectResponse
    {
        // Regra de negócio: só exclui se não tiver disciplinas.
        if ($curso->disciplinas()->exists()) {
            return back()->with('error', 'Este curso tem disciplinas. Desative-o em vez de excluir.');
        }

        try {
            $curso->delete();
        } catch (QueryException $e) {
            // Última linha de defesa: a chave estrangeira do banco recusou.
            Log::error('Falha ao excluir curso', ['curso_id' => $curso->id, 'erro' => $e->getMessage()]);

            return back()->with('error', 'Não foi possível excluir o curso. Desative-o em vez de excluir.');
        }

        return redirect()->route('admin.cursos.index')
            ->with('success', 'Curso excluído com sucesso.');
    }
}
