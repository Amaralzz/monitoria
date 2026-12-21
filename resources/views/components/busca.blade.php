{{-- Caixa de busca (GET). O conteúdo do slot entra antes do botão (ex.: um filtro extra). --}}
@props(['placeholder' => 'Buscar...'])

<form method="GET" class="row g-2 mb-3" role="search">
    <div class="col-sm-6 col-lg-4">
        <label for="busca" class="visually-hidden">Buscar</label>
        <input type="search" id="busca" name="busca" value="{{ request('busca') }}"
               class="form-control" placeholder="{{ $placeholder }}">
    </div>
    {{ $slot }}
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">
            <i class="bi bi-search" aria-hidden="true"></i> Buscar
        </button>
        @if (request()->hasAny(['busca', 'curso_id', 'perfil']))
            <a href="{{ url()->current() }}" class="btn btn-link">Limpar</a>
        @endif
    </div>
</form>
