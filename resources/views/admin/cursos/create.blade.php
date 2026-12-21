@extends('layouts.app')

@section('titulo', 'Novo curso')

@section('conteudo')
    <div class="card" style="max-width: 40rem">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.cursos.store') }}" novalidate>
                @include('admin.cursos._form')
            </form>
        </div>
    </div>
@endsection
