<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Regra de senha do sistema inteiro: mínimo de 8 caracteres, com letras e números.
        // Quem usa Password::default() (como a redefinição de senha) segue esta regra.
        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        // Links de paginação com o visual do Bootstrap 5.
        Paginator::useBootstrapFive();
    }
}
