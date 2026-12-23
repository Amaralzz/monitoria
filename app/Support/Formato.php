<?php

namespace App\Support;

/**
 * Formatação brasileira usada nas telas.
 */
class Formato
{
    /** Nota em formato brasileiro, sem ",00" desnecessário: 60 → "60"; 2.5 → "2,5"; 7.25 → "7,25". */
    public static function nota(float|string|null $valor): string
    {
        if ($valor === null || $valor === '') {
            return '—';
        }

        $texto = number_format((float) $valor, 2, ',', '.');

        return rtrim(rtrim($texto, '0'), ',');
    }
}
