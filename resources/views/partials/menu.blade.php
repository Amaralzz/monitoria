{{--
    Menu lateral. Cada item aparece só para o perfil certo, com @role('...').
    Lembrete: esconder o item NÃO protege a página. A proteção de verdade
    é o middleware 'role:...' na rota.
--}}
<nav class="mt-2" aria-label="Menu principal">
    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="list">
        <li class="nav-item">
            <a href="{{ route('inicio') }}" @class(['nav-link', 'active' => request()->routeIs('inicio')])>
                <i class="nav-icon bi bi-house" aria-hidden="true"></i>
                <p>Início</p>
            </a>
        </li>

        {{-- Os itens de cada perfil entram aqui a partir da Etapa 2, por exemplo:
        @role('administrador')
            <li class="nav-item"> ... Usuários ... </li>
        @endrole
        --}}
    </ul>
</nav>
