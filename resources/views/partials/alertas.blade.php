{{-- Mensagens de retorno: ->with('success'|'warning'|'error', ...) e o 'status' do Fortify. --}}
@foreach (['success' => 'success', 'status' => 'info', 'warning' => 'warning', 'error' => 'danger'] as $chave => $cor)
    @if (session($chave))
        <div class="alert alert-{{ $cor }} alert-dismissible fade show" role="alert">
            {{ session($chave) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @endif
@endforeach
