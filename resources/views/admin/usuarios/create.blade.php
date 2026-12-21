@extends('layouts.app')

@section('titulo', 'Novo usuário')

@section('conteudo')
    <div class="card" style="max-width: 40rem">
        <div class="card-body">
            <div class="alert alert-info" role="note">
                <i class="bi bi-envelope" aria-hidden="true"></i>
                Você não define a senha. O novo usuário receberá um e-mail com um link para criar a dele.
            </div>

            <form method="POST" action="{{ route('admin.usuarios.store') }}" novalidate>
                @include('admin.usuarios._form')
            </form>
        </div>
    </div>
@endsection
