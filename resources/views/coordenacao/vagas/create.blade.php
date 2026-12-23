@extends('layouts.app')

@section('titulo', 'Nova vaga · Edital '.$edital->numero)

@section('conteudo')
    <div class="card" style="max-width: 40rem">
        <div class="card-body">
            <form method="POST" action="{{ route('editais.vagas.store', $edital) }}" novalidate>
                @include('coordenacao.vagas._form')
            </form>
        </div>
    </div>
@endsection
