<?php

namespace Database\Seeders;

use App\Enums\Perfil;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Um usuário de teste para cada perfil. Dados FICTÍCIOS.
 * A senha está aqui de propósito, por isso este seeder nunca roda em produção
 * (veja DatabaseSeeder).
 */
class UsuarioSeeder extends Seeder
{
    public const SENHA_TESTE = 'Senha@123';

    public function run(): void
    {
        $usuarios = [
            ['name' => 'Ana Administradora', 'email' => 'admin@monitoria.test', 'perfil' => Perfil::Administrador],
            ['name' => 'Carlos Coordenador', 'email' => 'coordenacao@monitoria.test', 'perfil' => Perfil::Coordenacao],
            ['name' => 'Beatriz Avaliadora', 'email' => 'avaliador@monitoria.test', 'perfil' => Perfil::Avaliador],
            ['name' => 'Diego Candidato', 'email' => 'candidato@monitoria.test', 'perfil' => Perfil::Candidato],
        ];

        foreach ($usuarios as $dados) {
            // updateOrCreate: se o e-mail já existir, atualiza em vez de duplicar.
            $usuario = User::updateOrCreate(
                ['email' => $dados['email']],
                ['name' => $dados['name'], 'password' => self::SENHA_TESTE], // o cast 'hashed' do User criptografa
            );

            // syncRoles troca todos os perfis por este: garante um perfil só.
            $usuario->syncRoles($dados['perfil']->value);
        }
    }
}
