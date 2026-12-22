{{--
    Menu lateral. Cada item aparece só para o perfil certo, com @role('...').
    Lembrete: esconder o item NÃO protege a página. A proteção de verdade
    é o middleware 'role:...' na rota (routes/web.php).
--}}
<nav class="mt-2" aria-label="Menu principal">
    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="list">
        <li class="nav-item">
            <a href="{{ route('inicio') }}" @class(['nav-link', 'active' => request()->routeIs('inicio')])>
                <i class="nav-icon bi bi-house" aria-hidden="true"></i>
                <p>Início</p>
            </a>
        </li>

        @hasanyrole('coordenacao|administrador')
            <li class="nav-header">SELEÇÃO</li>
            <li class="nav-item">
                <a href="{{ route('editais.index') }}" @class(['nav-link', 'active' => request()->routeIs('editais.*')])>
                    <i class="nav-icon bi bi-file-earmark-text" aria-hidden="true"></i>
                    <p>Editais</p>
                </a>
            </li>
        @endhasanyrole

        @role('administrador')
            <li class="nav-header">ADMINISTRAÇÃO</li>
            <li class="nav-item">
                <a href="{{ route('admin.cursos.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.cursos.*')])>
                    <i class="nav-icon bi bi-building" aria-hidden="true"></i>
                    <p>Cursos</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.disciplinas.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.disciplinas.*')])>
                    <i class="nav-icon bi bi-journal-bookmark" aria-hidden="true"></i>
                    <p>Disciplinas</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.usuarios.index') }}" @class(['nav-link', 'active' => request()->routeIs('admin.usuarios.*')])>
                    <i class="nav-icon bi bi-people" aria-hidden="true"></i>
                    <p>Usuários</p>
                </a>
            </li>
        @endrole
    </ul>
</nav>
