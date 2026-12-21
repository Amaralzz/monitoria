<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * E-mail enviado a quem foi cadastrado pelo administrador, com o link para
 * criar a própria senha. Usa o mesmo mecanismo seguro do "esqueci minha senha":
 * um token que vale por 60 minutos e só funciona uma vez.
 */
class AcessoCriado extends Notification
{
    public function __construct(private string $token) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        return (new MailMessage)
            ->subject('Seu acesso ao '.config('app.name'))
            ->greeting("Olá, {$notifiable->name}!")
            ->line('Você foi cadastrado no '.config('app.name').'.')
            ->line('Clique no botão abaixo para criar a sua senha.')
            ->action('Criar minha senha', $url)
            ->line('O link vale por 60 minutos. Se ele expirar, use a opção "Esqueci minha senha" na tela de login.')
            ->salutation('Atenciosamente, equipe do '.config('app.name'));
    }
}
