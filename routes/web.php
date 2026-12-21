<?php

use App\Http\Controllers\Admin\CursoController;
use App\Http\Controllers\Admin\DisciplinaController;
use App\Http\Controllers\Admin\UsuarioController;
use Illuminate\Support\Facades\Route;

// As rotas de login, logout e redefinição de senha são criadas pelo Fortify
// (veja `php artisan route:list`).

Route::redirect('/', '/inicio');

Route::middleware('auth')->group(function () {
    Route::view('/inicio', 'inicio')->name('inicio');

    // Área do administrador: endereços /admin/..., nomes admin.*
    Route::middleware('role:administrador')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('cursos', CursoController::class)->except('show');
        Route::resource('disciplinas', DisciplinaController::class)->except('show');

        // Usuários não são excluídos, só desativados: por isso sem 'destroy'.
        Route::resource('usuarios', UsuarioController::class)->except(['show', 'destroy']);
        Route::post('usuarios/{usuario}/reenviar-link', [UsuarioController::class, 'reenviarLink'])
            ->name('usuarios.reenviar-link');
    });
});
