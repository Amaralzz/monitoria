<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Perfil;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UsuarioRequest;
use App\Models\User;
use App\Notifications\AcessoCriado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        $perfil = Perfil::tryFrom((string) $request->query('perfil'));

        $usuarios = User::query()
            ->with('roles') // evita N+1 ao mostrar o perfil de cada um
            ->busca($request->query('busca'))
            ->when($perfil, fn ($q) => $q->role($perfil->value))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create(): View
    {
        return view('admin.usuarios.create', [
            'usuario' => new User(['ativo' => true]),
            'perfis' => User::perfisInternos(),
        ]);
    }

    public function store(UsuarioRequest $request): RedirectResponse
    {
        $dados = $request->validated();

        // Gravação composta (usuário + perfil): ou grava tudo, ou nada.
        $usuario = DB::transaction(function () use ($dados) {
            $usuario = User::create([
                'name' => $dados['name'],
                'email' => $dados['email'],
                'ativo' => $dados['ativo'],
                // Senha aleatória que ninguém conhece. O usuário cria a dele pelo link do e-mail.
                'password' => Str::password(32),
            ]);

            $usuario->syncRoles($dados['perfil']);

            return $usuario;
        });

        if (! $this->enviarLinkDeAcesso($usuario)) {
            return redirect()->route('admin.usuarios.edit', $usuario)
                ->with('warning', 'Usuário cadastrado, mas o e-mail não pôde ser enviado. Use "Reenviar link de acesso".');
        }

        return redirect()->route('admin.usuarios.index')
            ->with('success', "Usuário cadastrado. Um link para criar a senha foi enviado para {$usuario->email}.");
    }

    public function edit(User $usuario): View
    {
        $perfis = $usuario->perfil() === Perfil::Candidato
            ? [Perfil::Candidato]
            : User::perfisInternos();

        return view('admin.usuarios.edit', compact('usuario', 'perfis'));
    }

    public function update(UsuarioRequest $request, User $usuario): RedirectResponse
    {
        $dados = $request->validated();

        DB::transaction(function () use ($usuario, $dados) {
            $usuario->update([
                'name' => $dados['name'],
                'email' => $dados['email'],
                'ativo' => $dados['ativo'],
            ]);

            $usuario->syncRoles($dados['perfil']);
        });

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuário atualizado com sucesso.');
    }

    public function reenviarLink(User $usuario): RedirectResponse
    {
        if (! $this->enviarLinkDeAcesso($usuario)) {
            return back()->with('error', 'Não foi possível enviar o e-mail agora. Tente novamente mais tarde.');
        }

        return back()->with('success', "Link de acesso reenviado para {$usuario->email}.");
    }

    /** Gera um token de redefinição de senha e manda o e-mail. Devolve false se falhar. */
    private function enviarLinkDeAcesso(User $usuario): bool
    {
        try {
            $token = Password::broker()->createToken($usuario);
            $usuario->notify(new AcessoCriado($token));

            return true;
        } catch (Throwable $e) {
            Log::error('Falha ao enviar link de acesso', ['user_id' => $usuario->id, 'erro' => $e->getMessage()]);

            return false;
        }
    }
}
