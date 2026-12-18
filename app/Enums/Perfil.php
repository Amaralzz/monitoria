<?php

namespace App\Enums;

/**
 * Perfis de acesso do sistema. O valor (ex.: 'coordenacao') é o nome do
 * perfil gravado na tabela `roles` da spatie/laravel-permission.
 */
enum Perfil: string
{
    case Administrador = 'administrador';
    case Coordenacao = 'coordenacao';
    case Avaliador = 'avaliador';
    case Candidato = 'candidato';

    /** Nome para mostrar na tela. */
    public function rotulo(): string
    {
        return match ($this) {
            self::Administrador => 'Administrador',
            self::Coordenacao => 'Coordenação',
            self::Avaliador => 'Avaliador',
            self::Candidato => 'Candidato',
        };
    }
}
