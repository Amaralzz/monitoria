@extends('layouts.guest')

@section('titulo', 'Redefinir senha')

@section('conteudo')
    <p class="login-box-msg">Crie uma nova senha: no mínimo 8 caracteres, com letras e números.</p>

    <form method="POST" action="{{ route('password.update') }}" novalidate>
        @csrf
        {{-- O token vem do link do e-mail e prova que a pessoa recebeu esse e-mail. --}}
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email', $request->email) }}"
                   @class(['form-control', 'is-invalid' => $errors->has('email')])
                   autocomplete="username" required
                   @error('email') aria-describedby="email-erro" @enderror>
            @error('email')
                <div id="email-erro" class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Nova senha</label>
            <input type="password" id="password" name="password"
                   @class(['form-control', 'is-invalid' => $errors->has('password')])
                   autocomplete="new-password" required autofocus
                   @error('password') aria-describedby="password-erro" @enderror>
            @error('password')
                <div id="password-erro" class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirme a nova senha</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-control" autocomplete="new-password" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Salvar nova senha</button>
    </form>
@endsection
