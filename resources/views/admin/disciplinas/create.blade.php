@extends('layouts.app')

@section('titulo', 'Nova disciplina')

@section('conteudo')
    <div class="card" style="max-width: 40rem">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.disciplinas.store') }}" novalidate>
                @include('admin.disciplinas._form')
            </form>
        </div>
    </div>
@endsection
