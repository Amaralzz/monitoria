{{-- Layout das páginas de erro. Não depende de login nem de banco, porque pode aparecer justamente quando algo deu errado. --}}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('codigo') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-body-secondary">
    <main class="container py-5 text-center">
        <p class="display-1 fw-bold text-primary">@yield('codigo')</p>
        <h1 class="h3">@yield('titulo')</h1>
        <p class="text-body-secondary">@yield('mensagem')</p>
        <a href="{{ url('/') }}" class="btn btn-primary">Voltar ao início</a>
    </main>
</body>
</html>
