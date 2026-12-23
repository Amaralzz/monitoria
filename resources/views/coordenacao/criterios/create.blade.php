@extends('layouts.app')

@section('titulo', 'Novo critério · Edital '.$grupo->edital->numero)

@section('conteudo')
    <div class="card" style="max-width: 40rem">
        <div class="card-body">
            <form method="POST" action="{{ route('grupos.criterios.store', $grupo) }}" novalidate>
                @include('coordenacao.criterios._form')
            </form>
        </div>
    </div>
@endsection
