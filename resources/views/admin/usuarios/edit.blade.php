@extends('layouts.app')

@section('titulo', 'Editar usuário')

@section('conteudo')
    <div class="card" style="max-width: 40rem">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.usuarios.update', $usuario) }}" novalidate>
                @method('PUT')
                @include('admin.usuarios._form')
            </form>
        </div>
    </div>

    <div class="card mt-3" style="max-width: 40rem">
        <div class="card-body">
            <h2 class="h6">Acesso</h2>
            <p class="text-body-secondary small mb-2">
                Envia um novo link para {{ $usuario->email }} criar ou trocar a senha. Use se o e-mail não chegou ou se o link expirou.
            </p>
            <form method="POST" action="{{ route('admin.usuarios.reenviar-link', $usuario) }}">
                @csrf
                <button type="submit" class="btn btn-outline-secondary">
                    <i class="bi bi-envelope-arrow-up" aria-hidden="true"></i> Reenviar link de acesso
                </button>
            </form>
        </div>
    </div>
@endsection
