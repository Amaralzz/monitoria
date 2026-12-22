@extends('layouts.app')

@section('titulo', 'Novo edital')

@section('conteudo')
    <div class="card" style="max-width: 56rem">
        <div class="card-body">
            <form method="POST" action="{{ route('editais.store') }}" novalidate>
                @include('coordenacao.editais._form')
            </form>
        </div>
    </div>
@endsection
