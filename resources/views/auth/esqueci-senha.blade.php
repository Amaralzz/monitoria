@extends('layouts.guest')

@section('titulo', 'Esqueci minha senha')

@section('conteudo')
    <p class="login-box-msg">Informe seu e-mail. Se ele estiver cadastrado, enviaremos um link para criar uma nova senha.</p>

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   @class(['form-control', 'is-invalid' => $errors->has('email')])
                   autocomplete="username" required autofocus
                   @error('email') aria-describedby="email-erro" @enderror>
            @error('email')
                <div id="email-erro" class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100">Enviar link</button>
    </form>

    <p class="mt-3 mb-0 text-center">
        <a href="{{ route('login') }}">Voltar para o login</a>
    </p>
@endsection
