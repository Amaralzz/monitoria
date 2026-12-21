<?php

namespace Tests\Feature\Admin;

use App\Enums\Perfil;
use App\Models\User;
use App\Notifications\AcessoCriado;
use Illuminate\Support\Facades\Notification;

class UsuarioTest extends AdminTestCase
{
    public function test_lista_usuarios_com_o_perfil(): void
    {
        $this->usuarioCom(Perfil::Avaliador, ['name' => 'Beatriz Avaliadora']);

        $this->actingAs($this->admin())
            ->get('/admin/usuarios')
            ->assertOk()
            ->assertSee('Beatriz Avaliadora')
            ->assertSee('Avaliador');
    }

    public function test_filtra_por_perfil_e_busca_por_email(): void
    {
        $this->usuarioCom(Perfil::Avaliador, ['email' => 'bia@monitoria.test']);
        $this->usuarioCom(Perfil::Coordenacao, ['email' => 'carlos@monitoria.test']);
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/usuarios?perfil=avaliador')
            ->assertSee('bia@monitoria.test')
            ->assertDontSee('carlos@monitoria.test');

        $this->actingAs($admin)->get('/admin/usuarios?busca=carlos')
            ->assertSee('carlos@monitoria.test')
            ->assertDontSee('bia@monitoria.test');
    }

    public function test_cadastra_usuario_e_envia_o_link_para_criar_a_senha(): void
    {
        Notification::fake();

        $this->actingAs($this->admin())
            ->post('/admin/usuarios', [
                'name' => 'Nova Avaliadora', 'email' => 'NOVA@monitoria.test', 'perfil' => 'avaliador', 'ativo' => '1',
            ])
            ->assertRedirect('/admin/usuarios')
            ->assertSessionHas('success');

        $novo = User::where('email', 'nova@monitoria.test')->firstOrFail(); // e-mail gravado em minúsculas
        $this->assertSame(Perfil::Avaliador, $novo->perfil());
        Notification::assertSentTo($novo, AcessoCriado::class);
    }

    public function test_nao_cadastra_candidato_pela_area_administrativa(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/usuarios', ['name' => 'Aluno', 'email' => 'aluno@monitoria.test', 'perfil' => 'candidato'])
            ->assertSessionHasErrors(['perfil' => 'Escolha um perfil válido.']);

        $this->assertDatabaseMissing('users', ['email' => 'aluno@monitoria.test']);
    }

    public function test_nao_aceita_email_repetido(): void
    {
        User::factory()->create(['email' => 'repetido@monitoria.test']);

        $this->actingAs($this->admin())
            ->post('/admin/usuarios', ['name' => 'X', 'email' => 'repetido@monitoria.test', 'perfil' => 'avaliador'])
            ->assertSessionHasErrors('email');
    }

    public function test_edita_nome_perfil_e_desativa_outro_usuario(): void
    {
        $usuario = $this->usuarioCom(Perfil::Avaliador);

        $this->actingAs($this->admin())
            ->put("/admin/usuarios/{$usuario->id}", [
                'name' => 'Nome Novo', 'email' => $usuario->email, 'perfil' => 'coordenacao', 'ativo' => '0',
            ])
            ->assertRedirect('/admin/usuarios');

        $usuario->refresh();
        $this->assertSame('Nome Novo', $usuario->name);
        $this->assertFalse($usuario->ativo);
        $this->assertSame(Perfil::Coordenacao, $usuario->perfil());
        $this->assertCount(1, $usuario->roles); // continua com UM perfil só
    }

    public function test_administrador_nao_desativa_a_si_mesmo(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put("/admin/usuarios/{$admin->id}", [
                'name' => $admin->name, 'email' => $admin->email, 'perfil' => 'administrador', 'ativo' => '0',
            ])
            ->assertSessionHasErrors(['ativo' => 'Você não pode desativar o seu próprio acesso.']);

        $this->assertTrue($admin->fresh()->ativo);
    }

    public function test_administrador_nao_tira_o_proprio_perfil(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put("/admin/usuarios/{$admin->id}", [
                'name' => $admin->name, 'email' => $admin->email, 'perfil' => 'avaliador', 'ativo' => '1',
            ])
            ->assertSessionHasErrors('perfil');

        $this->assertSame(Perfil::Administrador, $admin->fresh()->perfil());
    }

    public function test_o_sistema_nunca_fica_sem_administrador_ativo(): void
    {
        // Só existe UM administrador. Quem edita é sempre um admin ativo; então, para
        // ficar sem nenhum, ele teria que desativar ou rebaixar a si mesmo, o que é bloqueado.
        $unicoAdmin = $this->admin();

        $this->actingAs($unicoAdmin)
            ->put("/admin/usuarios/{$unicoAdmin->id}", [
                'name' => $unicoAdmin->name, 'email' => $unicoAdmin->email, 'perfil' => 'coordenacao', 'ativo' => '0',
            ])
            ->assertSessionHasErrors(['ativo', 'perfil']);

        $this->assertSame(1, User::role('administrador')->where('ativo', true)->count());
    }

    public function test_candidato_continua_candidato_na_edicao(): void
    {
        $candidato = $this->usuarioCom(Perfil::Candidato);

        $this->actingAs($this->admin())
            ->put("/admin/usuarios/{$candidato->id}", [
                'name' => $candidato->name, 'email' => $candidato->email, 'perfil' => 'administrador', 'ativo' => '1',
            ])
            ->assertSessionHasErrors('perfil');

        $this->assertSame(Perfil::Candidato, $candidato->fresh()->perfil());
    }

    public function test_reenvia_o_link_de_acesso(): void
    {
        Notification::fake();
        $usuario = $this->usuarioCom(Perfil::Avaliador);

        $this->actingAs($this->admin())
            ->post("/admin/usuarios/{$usuario->id}/reenviar-link")
            ->assertSessionHas('success');

        Notification::assertSentTo($usuario, AcessoCriado::class);
    }

    public function test_o_link_do_email_leva_a_tela_de_criar_senha(): void
    {
        Notification::fake();
        $usuario = $this->usuarioCom(Perfil::Avaliador);

        $this->actingAs($this->admin())->post("/admin/usuarios/{$usuario->id}/reenviar-link");
        auth()->logout();

        Notification::assertSentTo($usuario, AcessoCriado::class, function (AcessoCriado $notificacao) use ($usuario) {
            $url = $notificacao->toMail($usuario)->actionUrl;
            $this->get($url)->assertOk()->assertSee('Salvar nova senha');

            return true;
        });
    }

    public function test_coordenacao_recebe_403(): void
    {
        $coordenador = $this->usuarioCom(Perfil::Coordenacao);

        $this->actingAs($coordenador)->get('/admin/usuarios')->assertForbidden();
        $this->actingAs($coordenador)
            ->post('/admin/usuarios', ['name' => 'X', 'email' => 'x@monitoria.test', 'perfil' => 'administrador'])
            ->assertForbidden();
    }
}
