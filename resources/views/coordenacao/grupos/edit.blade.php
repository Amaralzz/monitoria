@extends('layouts.app')

@php($edital = $grupo->edital)

@section('titulo', 'Editar grupo · Edital '.$edital->numero)

@section('conteudo')
    <div class="card" style="max-width: 40rem">
        <div class="card-body">
            <form method="POST" action="{{ route('grupos.update', $grupo) }}" novalidate>
                @method('PUT')
                @include('coordenacao.grupos._form')
            </form>
        </div>
    </div>
@endsection
