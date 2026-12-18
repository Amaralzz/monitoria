<?php

namespace App\Providers;

use App\Actions\Fortify\ResetUserPassword;
use App\Http\Responses\RespostaPedidoLinkSenha;
use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;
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

        // Limite de tentativas de login: veja 'limiters' em config/fortify.php.
    }
}
