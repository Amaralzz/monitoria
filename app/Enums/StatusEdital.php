<?php

namespace App\Enums;

/**
 * O que uma PESSOA decide sobre o edital. A fase (inscrições, avaliação...)
 * não fica aqui: ela é calculada pelas datas (veja FaseEdital).
 */
enum StatusEdital: string
{
    case Rascunho = 'rascunho';
    case Publicado = 'publicado';

    public function rotulo(): string
    {
        return match ($this) {
            self::Rascunho => 'Rascunho',
            self::Publicado => 'Publicado',
        };
    }

    /** Cor da etiqueta (classes do Bootstrap). */
    public function cor(): string
    {
        return match ($this) {
            self::Rascunho => 'secondary',
            self::Publicado => 'primary',
        };
    }
}
