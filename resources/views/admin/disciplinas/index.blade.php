@extends('layouts.app')

@section('titulo', 'Disciplinas')

@section('conteudo')
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.disciplinas.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Nova disciplina
        </a>
    </div>

    <x-busca placeholder="Nome ou código">
        <div class="col-sm-6 col-lg-3">
            <label for="curso_id" class="visually-hidden">Filtrar por curso</label>
            <select id="curso_id" name="curso_id" class="form-select">
                <option value="">Todos os cursos</option>
                @foreach ($cursos as $curso)
                    <option value="{{ $curso->id }}" @selected(request('curso_id') == $curso->id)>
                        {{ $curso->sigla }} — {{ $curso->nome }}
                    </option>
                @endforeach
            </select>
        </div>
    </x-busca>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <caption class="visually-hidden">Lista de disciplinas</caption>
                    <thead>
                        <tr>
                            <th scope="col">Código</th>
                            <th scope="col">Nome</th>
                            <th scope="col">Curso</th>
                            <th scope="col" class="text-center">Período</th>
                            <th scope="col">Situação</th>
                            <th scope="col" class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($disciplinas as $disciplina)
                            <tr>
                                <td class="fw-semibold">{{ $disciplina->codigo }}</td>
                                <td>{{ $disciplina->nome }}</td>
                                {{-- Graças ao with('curso') no controller, isto NÃO faz uma consulta nova por linha. --}}
                                <td>{{ $disciplina->curso->sigla }}</td>
                                <td class="text-center">{{ $disciplina->periodo ? $disciplina->periodo.'º' : '—' }}</td>
                                <td><x-situacao :ativo="$disciplina->ativo" /></td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.disciplinas.edit', $disciplina) }}" class="btn btn-sm btn-outline-primary"
                                       aria-label="Editar a disciplina {{ $disciplina->nome }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i> Editar
                                    </a>
                                    <form method="POST" action="{{ route('admin.disciplinas.destroy', $disciplina) }}" class="d-inline"
                                          data-confirmar="Excluir a disciplina {{ $disciplina->codigo }}? Esta ação não pode ser desfeita.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                aria-label="Excluir a disciplina {{ $disciplina->nome }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i> Excluir
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-body-secondary py-4">Nenhuma disciplina encontrada.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">{{ $disciplinas->links() }}</div>
@endsection
