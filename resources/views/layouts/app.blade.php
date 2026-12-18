<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <a href="#conteudo" class="visually-hidden-focusable btn btn-primary position-absolute m-2">Pular para o conteúdo</a>

    <div class="app-wrapper">
        {{-- Barra superior --}}
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Abrir ou fechar o menu">
                            <i class="bi bi-list" aria-hidden="true"></i>
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle" aria-hidden="true"></i>
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="dropdown-item-text small text-body-secondary">
                                {{ auth()->user()->perfil()?->rotulo() ?? 'Sem perfil' }}
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                {{-- Sair é POST com @csrf: um link GET poderia ser disparado por outro site. --}}
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sair
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        {{-- Menu lateral --}}
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="{{ route('inicio') }}" class="brand-link">
                    <i class="bi bi-mortarboard" aria-hidden="true"></i>
                    <span class="brand-text fw-light">Monitoria</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                @include('partials.menu')
            </div>
        </aside>

        {{-- Conteúdo da página --}}
        <main class="app-main" id="conteudo" tabindex="-1">
            <div class="app-content-header">
                <div class="container-fluid">
                    <h1 class="h3 mb-0">@yield('titulo')</h1>
                </div>
            </div>
            <div class="app-content">
                <div class="container-fluid">
                    @include('partials.alertas')
                    @yield('conteudo')
                </div>
            </div>
        </main>

        <footer class="app-footer small">
            {{ config('app.name') }}
        </footer>
    </div>
</body>
</html>
