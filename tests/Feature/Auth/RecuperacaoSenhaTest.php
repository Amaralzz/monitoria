<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class RecuperacaoSenhaTest extends TestCase
{
    use RefreshDatabase;

    private const MENSAGEM_NEUTRA = 'Se o e-mail estiver cadastrado, você receberá um link para redefinir a senha.';

    public function test_a_tela_de_esqueci_minha_senha_abre(): void
    {
        $this->get('/forgot-password')->assertOk()->assertSee('Enviar link');
    }

    public function test_envia_o_link_para_email_cadastrado(): void
    {
        // Notification::fake() "finge" o envio: nada sai de verdade, mas conseguimos conferir.
        Notification::fake();
        $usuario = User::factory()->create();

        $this->post('/forgot-password', ['email' => $usuario->email])
            ->assertSessionHas('status', self::MENSAGEM_NEUTRA);

        Notification::assertSentTo($usuario, ResetPassword::class);
    }

    public function test_email_nao_cadastrado_recebe_a_mesma_resposta(): void
    {
        Notification::fake();

        $this->post('/forgot-password', ['email' => 'ninguem@monitoria.test'])
            ->assertSessionHas('status', self::MENSAGEM_NEUTRA)
            ->assertSessionHasNoErrors();

        Notification::assertNothingSent();
    }

    public function test_redefine_a_senha_com_token_valido(): void
    {
        $usuario = User::factory()->create();
        $token = Password::createToken($usuario);

        $this->get("/reset-password/{$token}?email={$usuario->email}")->assertOk();

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $usuario->email,
            'password' => 'NovaSenha1',
            'password_confirmation' => 'NovaSenha1',
        ])->assertRedirect('/login');

        $this->assertTrue(Hash::check('NovaSenha1', $usuario->fresh()->password));
    }

    public function test_recusa_senha_fraca(): void
    {
        $usuario = User::factory()->create();
        $token = Password::createToken($usuario);

        // Só letras, sem números: fere a regra de senha.
        $this->post('/reset-password', [
            'token' => $token,
            'email' => $usuario->email,
            'password' => 'somenteletras',
            'password_confirmation' => 'somenteletras',
        ])->assertSessionHasErrors('password');
    }

    public function test_recusa_token_invalido(): void
    {
        $usuario = User::factory()->create();

        $this->post('/reset-password', [
            'token' => 'token-inventado',
            'email' => $usuario->email,
            'password' => 'NovaSenha1',
            'password_confirmation' => 'NovaSenha1',
        ])->assertSessionHasErrors('email');

        $this->assertFalse(Hash::check('NovaSenha1', $usuario->fresh()->password));
    }
}
