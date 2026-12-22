<?php

namespace App\Enums;

/**
 * Em que momento do calendário o edital está. Nunca é gravada no banco:
 * Edital::fase() calcula comparando as datas com o relógio.
 */
enum FaseEdital: string
{
    case InscricoesEmBreve = 'inscricoes_em_breve';
    case Inscricoes = 'inscricoes';
    case Avaliacao = 'avaliacao';
    case AguardandoResultado = 'aguardando_resultado';
    case ResultadoPreliminar = 'resultado_preliminar';
    case Recursos = 'recursos';
    case AnaliseRecursos = 'analise_recursos';
    case ResultadoFinal = 'resultado_final';

    public function rotulo(): string
    {
        return match ($this) {
            self::InscricoesEmBreve => 'Inscrições em breve',
            self::Inscricoes => 'Inscrições abertas',
            self::Avaliacao => 'Em avaliação',
            self::AguardandoResultado => 'Aguardando resultado',
            self::ResultadoPreliminar => 'Resultado preliminar',
            self::Recursos => 'Prazo de recursos',
            self::AnaliseRecursos => 'Análise de recursos',
            self::ResultadoFinal => 'Resultado final',
        };
    }

    public function cor(): string
    {
        return match ($this) {
            self::InscricoesEmBreve => 'info',
            self::Inscricoes => 'success',
            self::ResultadoFinal => 'dark',
            default => 'warning',
        };
    }
}
