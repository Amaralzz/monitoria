@extends('layouts.app')

@section('titulo', 'Novo grupo de critérios · Edital '.$edital->numero)

@section('conteudo')
    <div class="card" style="max-width: 40rem">
        <div class="card-body">
            <form method="POST" action="{{ route('editais.grupos.store', $edital) }}" novalidate>
                @include('coordenacao.grupos._form')
            </form>
        </div>
    </div>
@endsection
