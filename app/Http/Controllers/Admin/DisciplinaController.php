<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DisciplinaRequest;
use App\Models\Curso;
use App\Models\Disciplina;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class DisciplinaController extends Controller
{
    public function index(Request $request): View
    {
        $disciplinas = Disciplina::query()
            ->with('curso') // evita o problema N+1 (veja a aula)
            ->busca($request->query('busca'))
            ->when($request->integer('curso_id'), fn ($q, $cursoId) => $q->where('curso_id', $cursoId))
            ->orderBy('nome')
            ->paginate(15)
            ->withQueryString();

        $cursos = Curso::orderBy('nome')->get(['id', 'nome', 'sigla']);

        return view('admin.disciplinas.index', compact('disciplinas', 'cursos'));
    }

    public function create(): View
    {
        return view('admin.disciplinas.create', [
            'disciplina' => new Disciplina(['ativo' => true]),
            'cursos' => $this->cursosParaEscolha(),
        ]);
    }

    public function store(DisciplinaRequest $request): RedirectResponse
    {
        Disciplina::create($request->validated());

        return redirect()->route('admin.disciplinas.index')
            ->with('success', 'Disciplina cadastrada com sucesso.');
    }

    public function edit(Disciplina $disciplina): View
    {
        return view('admin.disciplinas.edit', [
            'disciplina' => $disciplina,
            'cursos' => $this->cursosParaEscolha($disciplina->curso_id),
        ]);
    }

    public function update(DisciplinaRequest $request, Disciplina $disciplina): RedirectResponse
    {
        $disciplina->update($request->validated());

        return redirect()->route('admin.disciplinas.index')
            ->with('success', 'Disciplina atualizada com sucesso.');
    }

    public function destroy(Disciplina $disciplina): RedirectResponse
    {
        try {
            $disciplina->delete();
        } catch (QueryException $e) {
            // A partir da Etapa 3, uma disciplina usada em vaga de edital nÃ£o pode ser apagada.
            Log::error('Falha ao excluir disciplina', ['disciplina_id' => $disciplina->id, 'erro' => $e->getMessage()]);

            return back()->with('error', 'Esta disciplina estÃ¡ em uso. Desative-a em vez de excluir.');
        }

        return redirect()->route('admin.disciplinas.index')
            ->with('success', 'Disciplina excluÃ­da com sucesso.');
    }

    /** Cursos ativos para o campo de escolha, mais o curso atual (se estiver inativo). */
    private function cursosParaEscolha(?int $cursoAtual = null)
    {
        return Curso::query()
            ->where(fn ($q) => $q->where('ativo', true)->orWhere('id', $cursoAtual))
            ->orderBy('nome')
            ->get(['id', 'nome', 'sigla', 'ativo']);
    }
}
