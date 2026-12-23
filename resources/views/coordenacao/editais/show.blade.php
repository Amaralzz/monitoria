@extends('layouts.app')

@section('titulo', 'Edital '.$edital->numero)

@section('conteudo')
    @php($faseAtual = $edital->fase())
    @php($podeEditar = auth()->user()->can('update', $edital))

    @include('coordenacao.editais._publicacao')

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

    {{-- VAGAS --}}
    <div class="card mb-3" id="vagas">
        <div class="card-header d-flex align-items-center gap-2">
            <h2 class="h6 mb-0">Vagas <span class="text-body-secondary fw-normal">({{ $edital->vagas->sum('quantidade') }} no total)</span></h2>
            @if ($podeEditar)
                <a href="{{ route('editais.vagas.create', $edital) }}" class="btn btn-sm btn-primary ms-auto">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i> Adicionar vaga
                </a>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <caption class="visually-hidden">Vagas do edital</caption>
                    <thead>
                        <tr>
                            <th scope="col">Disciplina</th>
                            <th scope="col">Curso</th>
                            <th scope="col" class="text-center">Quantidade</th>
                            <th scope="col">Bolsa</th>
                            @if ($podeEditar)<th scope="col" class="text-end">Ações</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($edital->vagas->sortBy('disciplina.nome') as $vaga)
                            <tr>
                                <td>{{ $vaga->disciplina->codigo }} — {{ $vaga->disciplina->nome }}</td>
                                <td>{{ $vaga->disciplina->curso->sigla }}</td>
                                <td class="text-center">{{ $vaga->quantidade }}</td>
                                <td>{{ $vaga->com_bolsa ? 'Com bolsa' : 'Voluntária' }}</td>
                                @if ($podeEditar)
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('vagas.edit', $vaga) }}" class="btn btn-sm btn-outline-primary"
                                           aria-label="Editar a vaga de {{ $vaga->disciplina->nome }}"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                        <form method="POST" action="{{ route('vagas.destroy', $vaga) }}" class="d-inline"
                                              data-confirmar="Remover a vaga de {{ $vaga->disciplina->nome }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    aria-label="Remover a vaga de {{ $vaga->disciplina->nome }}"><i class="bi bi-trash" aria-hidden="true"></i></button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-body-secondary py-3">Nenhuma vaga cadastrada.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- CRITÉRIOS --}}
    @php($soma = $edital->somaDosGrupos())
    <div class="card mb-3" id="criterios">
        <div class="card-header d-flex align-items-center gap-2">
            <h2 class="h6 mb-0">
                Critérios de avaliação
                <span @class(['badge ms-1', 'text-bg-success' => $soma == 100, 'text-bg-warning' => $soma != 100])>
                    Soma dos grupos: {{ \App\Support\Formato::nota($soma) }} de 100
                </span>
            </h2>
            @if ($podeEditar)
                <a href="{{ route('editais.grupos.create', $edital) }}" class="btn btn-sm btn-primary ms-auto">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i> Adicionar grupo
                </a>
            @endif
        </div>
        <div class="card-body">
            @forelse ($edital->gruposCriterios as $grupo)
                @php($somaCriterios = $grupo->criterios->sum('pontuacao_maxima'))
                <section @class(['mb-4' => ! $loop->last]) aria-labelledby="grupo-{{ $grupo->id }}">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <h3 class="h6 mb-0" id="grupo-{{ $grupo->id }}">
                            {{ $grupo->ordem }}. {{ $grupo->nome }}
                            <span class="text-body-secondary fw-normal">· máximo {{ \App\Support\Formato::nota($grupo->pontuacao_maxima) }} pontos</span>
                            @if ($grupo->ordem === $edital->gruposCriterios->first()->ordem)
                                <span class="badge text-bg-light border fw-normal">1º desempate</span>
                            @endif
                        </h3>
                        @if ($podeEditar)
                            <div class="text-nowrap">
                                <a href="{{ route('grupos.criterios.create', $grupo) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-plus-lg" aria-hidden="true"></i> Critério
                                </a>
                                <a href="{{ route('grupos.edit', $grupo) }}" class="btn btn-sm btn-outline-secondary"
                                   aria-label="Editar o grupo {{ $grupo->nome }}"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                <form method="POST" action="{{ route('grupos.destroy', $grupo) }}" class="d-inline"
                                      data-confirmar="Remover o grupo {{ $grupo->nome }} e todos os critérios dele?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                            aria-label="Remover o grupo {{ $grupo->nome }}"><i class="bi bi-trash" aria-hidden="true"></i></button>
                                </form>
                            </div>
                        @endif
                    </div>

                    @if ($grupo->criterios->isEmpty())
                        <p class="text-body-secondary small mb-0">Nenhum critério neste grupo.</p>
                    @else
                        <table class="table table-sm mb-1 align-middle">
                            <caption class="visually-hidden">Critérios do grupo {{ $grupo->nome }}</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Critério</th>
                                    <th scope="col" class="text-center">Máximo</th>
                                    <th scope="col">Orientação ao avaliador</th>
                                    @if ($podeEditar)<th scope="col" class="text-end">Ações</th>@endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($grupo->criterios as $criterio)
                                    <tr>
                                        <td>{{ $criterio->nome }}</td>
                                        <td class="text-center">{{ \App\Support\Formato::nota($criterio->pontuacao_maxima) }}</td>
                                        <td class="small text-body-secondary">{{ $criterio->orientacao ?? '—' }}</td>
                                        @if ($podeEditar)
                                            <td class="text-end text-nowrap">
                                                <a href="{{ route('criterios.edit', $criterio) }}" class="btn btn-sm btn-outline-primary"
                                                   aria-label="Editar o critério {{ $criterio->nome }}"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                                <form method="POST" action="{{ route('criterios.destroy', $criterio) }}" class="d-inline"
                                                      data-confirmar="Remover o critério {{ $criterio->nome }}?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                            aria-label="Remover o critério {{ $criterio->nome }}"><i class="bi bi-trash" aria-hidden="true"></i></button>
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if ($somaCriterios > $grupo->pontuacao_maxima)
                            <p class="small text-body-secondary mb-0">
                                <i class="bi bi-info-circle" aria-hidden="true"></i>
                                Os critérios somam {{ \App\Support\Formato::nota($somaCriterios) }}, mas o grupo conta no máximo
                                {{ \App\Support\Formato::nota($grupo->pontuacao_maxima) }} (teto do grupo).
                            </p>
                        @endif
                    @endif
                </section>
            @empty
                <p class="text-body-secondary mb-0">Nenhum grupo de critérios cadastrado.</p>
            @endforelse
        </div>
    </div>

    <a href="{{ route('editais.index') }}" class="btn btn-link px-0">&larr; Voltar para a lista</a>
@endsection
