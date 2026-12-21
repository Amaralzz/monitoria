@extends('layouts.app')

@section('titulo', 'Editar disciplina')

@section('conteudo')
    <div class="card" style="max-width: 40rem">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.disciplinas.update', $disciplina) }}" novalidate>
                @method('PUT')
                @include('admin.disciplinas._form')
            </form>
        </div>
    </div>
@endsection
