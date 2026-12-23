@extends('layouts.app')

@php($grupo = $criterio->grupo)

@section('titulo', 'Editar critério · Edital '.$grupo->edital->numero)

@section('conteudo')
    <div class="card" style="max-width: 40rem">
        <div class="card-body">
            <form method="POST" action="{{ route('criterios.update', $criterio) }}" novalidate>
                @method('PUT')
                @include('coordenacao.criterios._form')
            </form>
        </div>
    </div>
@endsection
