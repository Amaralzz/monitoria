<?php

namespace Tests\Feature\Coordenacao;

use App\Enums\FaseEdital;
use App\Models\Edital;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * A fase é CALCULADA pelas datas. Aqui "viajamos no tempo" para cada momento
 * do calendário e conferimos a fase. Não usa banco: o edital só existe na memória.
 */
class FaseEditalTest extends TestCase
{
    private function edital(): Edital
    {
        return Edital::factory()->make([
            'criado_por' => 1,
            'inscricao_inicio' => '2027-03-01 08:00',
            'inscricao_fim' => '2027-03-10 23:59',
            'avaliacao_inicio' => '2027-03-12 08:00',
            'avaliacao_fim' => '2027-03-15 18:00',
            'resultado_preliminar_em' => '2027-03-16 10:00',
            'recurso_inicio' => '2027-03-16 10:00',
            'recurso_fim' => '2027-03-18 23:59',
            'resultado_final_em' => '2027-03-22 10:00',
        ]);
    }

    /** Cada linha: [momento, fase esperada]. O PHPUnit roda o teste uma vez por linha. */
    public static function momentos(): array
    {
        return [
            'antes das inscrições' => ['2027-02-28 12:00', FaseEdital::InscricoesEmBreve],
            'no minuto em que abre' => ['2027-03-01 08:00', FaseEdital::Inscricoes],
            'durante as inscrições' => ['2027-03-05 15:00', FaseEdital::Inscricoes],
            'no último minuto' => ['2027-03-10 23:59', FaseEdital::Inscricoes],
            'entre inscrição e avaliação' => ['2027-03-11 09:00', FaseEdital::Avaliacao],
            'durante a avaliação' => ['2027-03-13 09:00', FaseEdital::Avaliacao],
            'esperando o resultado' => ['2027-03-15 20:00', FaseEdital::AguardandoResultado],
            'no prazo de recursos' => ['2027-03-17 09:00', FaseEdital::Recursos],
            'analisando recursos' => ['2027-03-20 09:00', FaseEdital::AnaliseRecursos],
            'depois do resultado final' => ['2027-04-01 09:00', FaseEdital::ResultadoFinal],
        ];
    }

    #[DataProvider('momentos')]
    public function test_a_fase_acompanha_o_calendario(string $momento, FaseEdital $esperada): void
    {
        $this->travelTo(Carbon::parse($momento)); // "viaja" para aquele momento

        $this->assertSame($esperada, $this->edital()->fase());
    }
}
