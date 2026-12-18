{{-- Mensagens de sucesso (->with('success', ...)) e de status do Fortify. --}}
@foreach (['success' => 'success', 'status' => 'info'] as $chave => $cor)
    @if (session($chave))
        <div class="alert alert-{{ $cor }} alert-dismissible fade show" role="alert">
            {{ session($chave) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @endif
@endforeach
