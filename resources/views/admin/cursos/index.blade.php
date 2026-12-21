@extends('layouts.app')

@section('titulo', 'Cursos')

@section('conteudo')
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.cursos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Novo curso
        </a>
    </div>

    <x-busca placeholder="Nome ou sigla" />

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <caption class="visually-hidden">Lista de cursos</caption>
                    <thead>
                        <tr>
                            <th scope="col">Sigla</th>
                            <th scope="col">Nome</th>
                            <th scope="col" class="text-center">Disciplinas</th>
                            <th scope="col">Situação</th>
                            <th scope="col">Cadastrado em</th>
                            <th scope="col" class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($cursos as $curso)
                            <tr>
                                <td class="fw-semibold">{{ $curso->sigla }}</td>
                                <td>{{ $curso->nome }}</td>
                                <td class="text-center">{{ $curso->disciplinas_count }}</td>
                                <td><x-situacao :ativo="$curso->ativo" /></td>
                                <td>{{ $curso->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.cursos.edit', $curso) }}" class="btn btn-sm btn-outline-primary"
                                       aria-label="Editar o curso {{ $curso->nome }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i> Editar
                                    </a>
                                    <form method="POST" action="{{ route('admin.cursos.destroy', $curso) }}" class="d-inline"
                                          data-confirmar="Excluir o curso {{ $curso->sigla }}? Esta ação não pode ser desfeita.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                aria-label="Excluir o curso {{ $curso->nome }}">
                                            <i class="bi bi-trash" aria-hidden="true"></i> Excluir
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-body-secondary py-4">Nenhum curso encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">{{ $cursos->links() }}</div>
@endsection
