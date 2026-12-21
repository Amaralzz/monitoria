<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_tela_de_login_abre(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Entre com seu e-mail e senha');
    }

    public function test_visitante_que_abre_o_inicio_vai_para_o_login(): void
    {
        $this->get('/inicio')->assertRedirect('/login');
    }

    public function test_a_raiz_do_site_leva_ao_inicio(): void
    {
        $this->get('/')->assertRedirect('/inicio');
    }

    public function test_login_com_email_e_senha_corretos(): void
    {
        $usuario = User::factory()->create(['password' => 'Senha123']);

        $this->post('/login', ['email' => $usuario->email, 'password' => 'Senha123'])
            ->assertRedirect('/inicio');

        $this->assertAuthenticatedAs($usuario);
    }

    public function test_senha_errada_mostra_mensagem_generica(): void
    {
        $usuario = User::factory()->create(['password' => 'Senha123']);

        $this->post('/login', ['email' => $usuario->email, 'password' => 'errada999'])
            ->assertSessionHasErrors(['email' => 'E-mail ou senha incorretos.']);

        $this->assertGuest();
    }

    public function test_email_inexistente_mostra_a_mesma_mensagem(): void
    {
        // A mesma mensagem da senha errada: assim não dá para descobrir quem tem conta.
        $this->post('/login', ['email' => 'ninguem@monitoria.test', 'password' => 'qualquer1'])
            ->assertSessionHasErrors(['email' => 'E-mail ou senha incorretos.']);
    }

    public function test_bloqueia_depois_de_5_senhas_erradas(): void
    {
        $usuario = User::factory()->create(['password' => 'Senha123']);

        for ($i = 1; $i <= 5; $i++) {
            $this->post('/login', ['email' => $usuario->email, 'password' => 'errada999']);
        }

        // Na 6ª tentativa, mesmo com a senha CERTA, continua bloqueado.
        $resposta = $this->post('/login', ['email' => $usuario->email, 'password' => 'Senha123']);

        $resposta->assertSessionHasErrors('email');
        $this->assertStringContainsString('Muitas tentativas', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_quem_ja_esta_logado_e_abre_o_login_vai_para_o_inicio(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/login')
            ->assertRedirect('/inicio');
    }

    public function test_usuario_desativado_com_senha_certa_ve_o_aviso(): void
    {
        $usuario = User::factory()->inativo()->create(['password' => 'Senha123']);

        $this->post('/login', ['email' => $usuario->email, 'password' => 'Senha123'])
            ->assertSessionHasErrors(['email' => 'Seu acesso está desativado. Procure a administração.']);

        $this->assertGuest();
    }

    public function test_usuario_desativado_com_senha_errada_ve_a_mensagem_generica(): void
    {
        // Quem não sabe a senha não descobre nem que a conta existe, nem que está desativada.
        $usuario = User::factory()->inativo()->create(['password' => 'Senha123']);

        $this->post('/login', ['email' => $usuario->email, 'password' => 'errada999'])
            ->assertSessionHasErrors(['email' => 'E-mail ou senha incorretos.']);
    }

    public function test_usuario_desativado_durante_o_uso_e_desconectado_no_proximo_clique(): void
    {
        $usuario = User::factory()->create();
        $this->actingAs($usuario)->get('/inicio')->assertOk();

        $usuario->update(['ativo' => false]); // o administrador desativou

        $this->get('/inicio')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_sair_encerra_a_sessao(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }
}
