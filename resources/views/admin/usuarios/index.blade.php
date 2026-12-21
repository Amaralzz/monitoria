@extends('layouts.app')

@section('titulo', 'Usuários')

@section('conteudo')
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus" aria-hidden="true"></i> Novo usuário
        </a>
    </div>

    <x-busca placeholder="Nome ou e-mail">
        <div class="col-sm-6 col-lg-3">
            <label for="perfil" class="visually-hidden">Filtrar por perfil</label>
            <select id="perfil" name="perfil" class="form-select">
                <option value="">Todos os perfis</option>
                @foreach (\App\Enums\Perfil::cases() as $perfil)
                    <option value="{{ $perfil->value }}" @selected(request('perfil') === $perfil->value)>{{ $perfil->rotulo() }}</option>
                @endforeach
            </select>
        </div>
    </x-busca>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <caption class="visually-hidden">Lista de usuários</caption>
                    <thead>
                        <tr>
                            <th scope="col">Nome</th>
                            <th scope="col">E-mail</th>
                            <th scope="col">Perfil</th>
                            <th scope="col">Situação</th>
                            <th scope="col">Cadastrado em</th>
                            <th scope="col" class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($usuarios as $usuario)
                            <tr>
                                <td>
                                    {{ $usuario->name }}
                                    @if ($usuario->is(auth()->user()))
                                        <span class="badge text-bg-light border">você</span>
                                    @endif
                                </td>
                                <td>{{ $usuario->email }}</td>
                                <td>{{ $usuario->perfil()?->rotulo() ?? '—' }}</td>
                                <td><x-situacao :ativo="$usuario->ativo" /></td>
                                <td>{{ $usuario->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.usuarios.edit', $usuario) }}" class="btn btn-sm btn-outline-primary"
                                       aria-label="Editar o usuário {{ $usuario->name }}">
                                        <i class="bi bi-pencil" aria-hidden="true"></i> Editar
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-body-secondary py-4">Nenhum usuário encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">{{ $usuarios->links() }}</div>
@endsection
