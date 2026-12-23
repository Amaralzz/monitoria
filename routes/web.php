<?php

use App\Http\Controllers\Admin\CursoController;
use App\Http\Controllers\Admin\DisciplinaController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Coordenacao\CriterioController;
use App\Http\Controllers\Coordenacao\EditalController;
use App\Http\Controllers\Coordenacao\GrupoCriterioController;
use App\Http\Controllers\Coordenacao\VagaController;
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

    // Editais: Coordenação e Administrador. As regras que dependem do estado
    // (rascunho ou publicado) ficam na EditalPolicy.
    Route::middleware('role:coordenacao|administrador')->group(function () {
        // parameters(): sem isto, o Laravel tiraria o plural pelas regras do inglês
        // e o parâmetro viraria {editai}.
        Route::resource('editais', EditalController::class)->parameters(['editais' => 'edital']);
        Route::post('editais/{edital}/publicar', [EditalController::class, 'publicar'])->name('editais.publicar');
        Route::post('editais/{edital}/rascunho', [EditalController::class, 'voltarParaRascunho'])->name('editais.rascunho');

        // Rotas ANINHADAS e "rasas" (shallow): criar precisa saber o pai
        // (POST /editais/5/vagas); editar e excluir só precisam do próprio item (/vagas/12).
        $somente = ['create', 'store', 'edit', 'update', 'destroy'];

        Route::resource('editais.vagas', VagaController::class)
            ->only($somente)->shallow()->parameters(['editais' => 'edital']);

        Route::resource('editais.grupos', GrupoCriterioController::class)
            ->only($somente)->shallow()->parameters(['editais' => 'edital', 'grupos' => 'grupo']);

        Route::resource('grupos.criterios', CriterioController::class)
            ->only($somente)->shallow();
    });
});
