<?php

namespace App\Policies;

use App\Models\Edital;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Regras de "pode fazer isto com ESTE edital?".
 *
 * Quem pode entrar na área de editais (Coordenação e Administrador) já é
 * conferido pelo middleware 'role' na rota. Aqui ficam as regras que dependem
 * do ESTADO do edital, que o middleware não consegue ver.
 */
class EditalPolicy
{
    /** Editar: só enquanto for rascunho. Publicado fica travado (regra 6). */
    public function update(User $user, Edital $edital): Response
    {
        return $edital->isRascunho()
            ? Response::allow()
            : Response::deny('Edital publicado não pode ser editado.');
    }

    /** Excluir: só rascunho (regra 7). */
    public function delete(User $user, Edital $edital): Response
    {
        return $edital->isRascunho()
            ? Response::allow()
            : Response::deny('Edital publicado não pode ser excluído.');
    }
}
