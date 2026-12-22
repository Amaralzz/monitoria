@extends('layouts.app')

@section('titulo', 'Editais')

@section('conteudo')
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('editais.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Novo edital
        </a>
    </div>

    <x-busca placeholder="Número ou título">
        <div class="col-sm-6 col-lg-3">
            <label for="status" class="visually-hidden">Filtrar por status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Todos os status</option>
                @foreach (\App\Enums\StatusEdital::cases() as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->rotulo() }}</option>
                @endforeach
            </select>
        </div>
    </x-busca>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <caption class="visually-hidden">Lista de editais</caption>
                    <thead>
                        <tr>
                            <th scope="col">Número</th>
                            <th scope="col">Título</th>
                            <th scope="col">Situação</th>
                            <th scope="col">Inscrições</th>
                            <th scope="col" class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($editais as $edital)
                            <tr>
                                <td class="fw-semibold text-nowrap">{{ $edital->numero }}</td>
                                <td>{{ $edital->titulo }}</td>
                                <td><x-etiqueta-edital :edital="$edital" /></td>
                                <td class="text-nowrap small">
                                    {{ $edital->inscricao_inicio->format('d/m/Y') }} a {{ $edital->inscricao_fim->format('d/m/Y') }}
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('editais.show', $edital) }}" class="btn btn-sm btn-outline-primary"
                                       aria-label="Abrir o edital {{ $edital->numero }}">
                                        <i class="bi bi-folder2-open" aria-hidden="true"></i> Abrir
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-body-secondary py-4">Nenhum edital encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">{{ $editais->links() }}</div>
@endsection
