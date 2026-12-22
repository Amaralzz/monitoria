{{-- Rascunho mostra o status; publicado mostra a FASE calculada pelas datas. --}}
@props(['edital'])

@if ($edital->isRascunho())
    <span class="badge text-bg-{{ $edital->status->cor() }}">{{ $edital->status->rotulo() }}</span>
@else
    @php($fase = $edital->fase())
    <span class="badge text-bg-{{ $fase->cor() }}">{{ $fase->rotulo() }}</span>
@endif
