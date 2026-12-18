<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse;

/**
 * Resposta ao pedido de "esqueci minha senha".
 *
 * É a MESMA mensagem tanto quando o e-mail existe quanto quando não existe.
 * Assim ninguém consegue usar essa tela para descobrir quem tem conta.
 */
class RespostaPedidoLinkSenha implements FailedPasswordResetLinkRequestResponse, SuccessfulPasswordResetLinkRequestResponse
{
    public function toResponse($request): RedirectResponse
    {
        return back()->with('status', __('passwords.sent'));
    }
}
