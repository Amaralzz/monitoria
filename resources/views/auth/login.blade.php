@extends('layouts.guest')

@section('titulo', 'Entrar')

@section('conteudo')
    <p class="login-box-msg">Entre com seu e-mail e senha</p>

    <form method="POST" action="{{ route('login') }}" novalidate>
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

        <div class="mb-3">
            <label for="password" class="form-label">Senha</label>
            <input type="password" id="password" name="password"
                   @class(['form-control', 'is-invalid' => $errors->has('password')])
                   autocomplete="current-password" required
                   @error('password') aria-describedby="password-erro" @enderror>
            @error('password')
                <div id="password-erro" class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label" for="remember">Manter conectado</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Entrar</button>
    </form>

    <p class="mt-3 mb-0 text-center">
        <a href="{{ route('password.request') }}">Esqueci minha senha</a>
    </p>
@endsection
