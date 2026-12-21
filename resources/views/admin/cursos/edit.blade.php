@extends('layouts.app')

@section('titulo', 'Editar curso')

@section('conteudo')
    <div class="card" style="max-width: 40rem">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.cursos.update', $curso) }}" novalidate>
                {{-- Formulários HTML só conhecem GET e POST; @method('PUT') avisa o Laravel que é uma atualização. --}}
                @method('PUT')
                @include('admin.cursos._form')
            </form>
        </div>
    </div>
@endsection
