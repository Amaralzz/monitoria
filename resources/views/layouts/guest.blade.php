<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-page bg-body-secondary">
    <main class="login-box">
        <div class="card card-outline card-primary">
            <div class="card-header text-center">
                <i class="bi bi-mortarboard text-primary" aria-hidden="true"></i>
                <h1 class="h4 mb-0">{{ config('app.name') }}</h1>
            </div>
            <div class="card-body login-card-body">
                @include('partials.alertas')
                @yield('conteudo')
            </div>
        </div>
    </main>
</body>
</html>
