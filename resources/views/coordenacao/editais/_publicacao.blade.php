{{-- Quadro de publicação, no topo da página do edital. --}}
@if ($edital->isRascunho())
    <div @class(['card mb-3 border', 'border-warning' => $pendencias, 'border-success' => ! $pendencias])>
        <div class="card-body">
            @if ($pendencias)
                <h2 class="h6"><i class="bi bi-exclamation-triangle text-warning" aria-hidden="true"></i> Para publicar, falta:</h2>
                <ul class="mb-0">
                    @foreach ($pendencias as $pendencia)
                        <li>{{ $pendencia }}</li>
                    @endforeach
                </ul>
            @else
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <p class="mb-0"><i class="bi bi-check-circle text-success" aria-hidden="true"></i> O edital está completo e pode ser publicado.</p>
                    <form method="POST" action="{{ route('editais.publicar', $edital) }}"
                          data-confirmar="Publicar o edital {{ $edital->numero }}? Depois de publicado, datas, vagas e critérios ficam travados.">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-megaphone" aria-hidden="true"></i> Publicar edital
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@else
    @can('voltarParaRascunho', $edital)
        <div class="card mb-3">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
                <p class="mb-0 small">
                    <i class="bi bi-lock" aria-hidden="true"></i>
                    Edital publicado: datas, vagas e critérios estão travados. Para corrigir algo, volte-o a rascunho.
                </p>
                <form method="POST" action="{{ route('editais.rascunho', $edital) }}"
                      data-confirmar="Voltar o edital {{ $edital->numero }} a rascunho? Ele deixará de ficar visível até ser publicado de novo.">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Voltar a rascunho</button>
                </form>
            </div>
        </div>
    @endcan
@endif
