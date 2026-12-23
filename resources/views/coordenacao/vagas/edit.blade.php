@extends('layouts.app')

@php($edital = $vaga->edital)

@section('titulo', 'Editar vaga · Edital '.$edital->numero)

@section('conteudo')
    <div class="card" style="max-width: 40rem">
        <div class="card-body">
            <form method="POST" action="{{ route('vagas.update', $vaga) }}" novalidate>
                @method('PUT')
                @include('coordenacao.vagas._form')
            </form>
        </div>
    </div>
@endsection
