@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    @php($perfil = auth()->user()->perfil())

    <div class="card">
        <div class="card-body">
            <p class="fs-5 mb-1">Olá, {{ auth()->user()->name }}!</p>

            @if ($perfil)
                <p class="mb-0">Seu perfil: <span class="badge text-bg-primary">{{ $perfil->rotulo() }}</span></p>
            @else
                <div class="alert alert-warning mb-0 mt-2" role="alert">
                    Seu perfil ainda não foi definido. Procure a administração do sistema.
                </div>
            @endif
        </div>
    </div>
@endsection
