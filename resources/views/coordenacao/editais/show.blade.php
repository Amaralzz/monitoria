@extends('layouts.app')

@section('titulo', 'Edital '.$edital->numero)

@section('conteudo')
    @php($faseAtual = $edital->fase())

    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                <div>
                    <h2 class="h4 mb-1">{{ $edital->titulo }}</h2>
                    <x-etiqueta-edital :edital="$edital" />
                </div>

                <div class="d-flex gap-2">
                    {{-- @can pergunta à EditalPolicy: só mostra o botão se a ação for permitida. --}}
                    @can('update', $edital)
                        <a href="{{ route('editais.edit', $edital) }}" class="btn btn-outline-primary">
                            <i class="bi bi-pencil" aria-hidden="true"></i> Editar
                        </a>
                    @endcan
                    @can('delete', $edital)
                        <form method="POST" action="{{ route('editais.destroy', $edital) }}"
                              data-confirmar="Excluir o edital {{ $edital->numero }}? Esta ação não pode ser desfeita.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-trash" aria-hidden="true"></i> Excluir
                            </button>
                        </form>
                    @endcan
                </div>
            </div>

            @if ($edital->descricao)
                {{-- nl2br(e(...)): escapa o texto (contra XSS) e só DEPOIS transforma quebras de linha em <br>. --}}
                <p class="mt-3 mb-0">{!! nl2br(e($edital->descricao)) !!}</p>
            @endif

            <p class="small text-body-secondary mt-3 mb-0">
                Cadastrado por {{ $edital->criador->name }} em {{ $edital->created_at->format('d/m/Y H:i') }}
                @if ($edital->publicado_em)
                    · Publicado em {{ $edital->publicado_em->format('d/m/Y H:i') }}
                @endif
            </p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><h2 class="h6 mb-0">Calendário</h2></div>
        <div class="card-body p-0">
            <table class="table mb-0 align-middle">
                <caption class="visually-hidden">Calendário do edital</caption>
                <tbody>
                    @foreach (\App\Models\Edital::CALENDARIO as $campo => $rotulo)
                        <tr @class(['table-light' => $edital->{$campo}->isPast()])>
                            <th scope="row" class="fw-normal">{{ $rotulo }}</th>
                            <td class="text-end text-nowrap">
                                {{ $edital->{$campo}->format('d/m/Y \à\s H:i') }}
                                @if ($edital->{$campo}->isPast())
                                    <i class="bi bi-check2 text-success" aria-label="já passou"></i>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer small">
            Pelas datas, a fase atual seria: <strong>{{ $faseAtual->rotulo() }}</strong>
            @if ($edital->isRascunho())
                <span class="text-body-secondary">(vale só depois de publicado)</span>
            @endif
        </div>
    </div>

    <div class="alert alert-light border" role="note">
        <i class="bi bi-hourglass-split" aria-hidden="true"></i>
        <strong>Vagas, critérios e publicação</strong> chegam na próxima entrega (Etapa 3B).
    </div>

    <a href="{{ route('editais.index') }}" class="btn btn-link px-0">&larr; Voltar para a lista</a>
@endsection
