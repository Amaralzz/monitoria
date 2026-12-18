<?php

use Illuminate\Support\Facades\Route;

// As rotas de login, logout e redefinição de senha são criadas pelo Fortify
// (veja `php artisan route:list`).

Route::redirect('/', '/inicio');

Route::middleware('auth')->group(function () {
    Route::view('/inicio', 'inicio')->name('inicio');
});
