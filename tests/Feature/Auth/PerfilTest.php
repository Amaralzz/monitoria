<?php

namespace Tests\Feature\Auth;

use App\Enums\Perfil;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\PerfilSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PerfilTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PerfilSeeder::class);

        // Rota só para este teste, protegida como serão as páginas da Etapa 2.
        Route::middleware(['web', 'auth', 'role:administrador'])
            ->get('/_teste/area-admin', fn () => 'área do administrador');
    }

    public function test_o_inicio_mostra_o_perfil_do_usuario(): void
    {
        $usuario = User::factory()->create();
        $usuario->assignRole(Perfil::Coordenacao);

        $this->actingAs($usuario)
            ->get('/inicio')
            ->assertOk()
            ->assertSee('Coordenação');
    }

    public function test_usuario_sem_perfil_ve_o_aviso(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/inicio')
            ->assertOk()
            ->assertSee('Seu perfil ainda não foi definido');
    }

    public function test_administrador_acessa_a_area_dele(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Perfil::Administrador);

        $this->actingAs($admin)->get('/_teste/area-admin')->assertOk();
    }

    public function test_outro_perfil_recebe_403_mesmo_digitando_o_endereco(): void
    {
        $candidato = User::factory()->create();
        $candidato->assignRole(Perfil::Candidato);

        $this->actingAs($candidato)
            ->get('/_teste/area-admin')
            ->assertForbidden()
            ->assertSee('Acesso negado');
    }

    public function test_visitante_na_area_protegida_vai_para_o_login(): void
    {
        $this->get('/_teste/area-admin')->assertRedirect('/login');
    }

    public function test_pagina_inexistente_mostra_o_404_em_portugues(): void
    {
        $this->get('/pagina-que-nao-existe')
            ->assertNotFound()
            ->assertSee('Página não encontrada');
    }

    public function test_seeder_cria_um_usuario_por_perfil_sem_duplicar(): void
    {
        // Roda duas vezes de propósito: não pode duplicar nada.
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, User::count());

        foreach (Perfil::cases() as $perfil) {
            $this->assertSame(1, User::role($perfil->value)->count(), "Perfil {$perfil->value}");
        }
    }
}
