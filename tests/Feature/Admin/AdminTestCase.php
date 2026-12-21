<?php

namespace Tests\Feature\Admin;

use App\Enums\Perfil;
use App\Models\User;
use Database\Seeders\PerfilSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Base dos testes da área administrativa: banco limpo, perfis criados
 * e atalhos para criar usuários de cada perfil.
 */
abstract class AdminTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PerfilSeeder::class);
    }

    protected function usuarioCom(Perfil $perfil, array $atributos = []): User
    {
        $usuario = User::factory()->create($atributos);
        $usuario->assignRole($perfil);

        return $usuario;
    }

    protected function admin(): User
    {
        return $this->usuarioCom(Perfil::Administrador);
    }
}
