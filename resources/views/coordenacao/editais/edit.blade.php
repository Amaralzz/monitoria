@extends('layouts.app')

@section('titulo', 'Editar edital '.$edital->numero)

@section('conteudo')
    <div class="card" style="max-width: 56rem">
        <div class="card-body">
            <form method="POST" action="{{ route('editais.update', $edital) }}" novalidate>
                @method('PUT')
                @include('coordenacao.editais._form')
            </form>
        </div>
    </div>
@endsection
