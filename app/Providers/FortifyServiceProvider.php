<?php

namespace App\Providers;

use App\Actions\Fortify\ResetUserPassword;
use App\Http\Responses\RespostaPedidoLinkSenha;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Troca as respostas padrão do Fortify pela nossa, que é igual
        // com ou sem e-mail cadastrado.
        $this->app->bind(FailedPasswordResetLinkRequestResponse::class, RespostaPedidoLinkSenha::class);
        $this->app->bind(SuccessfulPasswordResetLinkRequestResponse::class, RespostaPedidoLinkSenha::class);
    }

    public function boot(): void
    {
        Fortify::loginView(fn () => view('auth.login'));
        Fortify::requestPasswordResetLinkView(fn () => view('auth.esqueci-senha'));
        Fortify::resetPasswordView(fn (Request $request) => view('auth.redefinir-senha', ['request' => $request]));

        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        // Como conferir o login. Igual ao padrão do Fortify, mais a regra do usuário desativado.
        Fortify::authenticateUsing(function (Request $request) {
            $usuario = User::where('email', $request->input('email'))->first();

            // E-mail inexistente ou senha errada: devolve null, e o Fortify mostra
            // "E-mail ou senha incorretos." (e conta a tentativa errada).
            if (! $usuario || ! Hash::check($request->input('password'), $usuario->password)) {
                return null;
            }

            // Senha certa, mas acesso desativado. Só quem sabe a senha chega aqui,
            // então esta mensagem não revela a um estranho que a conta existe.
            if (! $usuario->ativo) {
                throw ValidationException::withMessages([
                    Fortify::username() => 'Seu acesso está desativado. Procure a administração.',
                ]);
            }

            return $usuario;
        });

        // Limite de tentativas de login: veja 'limiters' em config/fortify.php.
    }
}
