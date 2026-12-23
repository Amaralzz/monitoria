<?php

namespace Database\Seeders;

use App\Enums\StatusEdital;
use App\Models\Disciplina;
use App\Models\Edital;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Dois editais de exemplo (fictícios). Depende de UsuarioSeeder e CursoSeeder.
 * As datas são relativas a "hoje", então o 001 está sempre com inscrições abertas.
 */
class EditalSeeder extends Seeder
{
    public function run(): void
    {
        $coordenador = User::where('email', 'coordenacao@monitoria.test')->firstOrFail();
        $hoje = now()->startOfDay();

        // 001: publicado e completo, inscrições abertas.
        $completo = $this->edital('001/2027', 'Seleção de Monitores 2027/1', $coordenador, $hoje->copy()->subDays(2));
        $completo->status = StatusEdital::Publicado;
        $completo->publicado_em ??= now();
        $completo->save();

        foreach ([['SI301', 2, true], ['SI201', 1, false], ['MAT101', 2, true]] as [$codigo, $quantidade, $bolsa]) {
            $completo->vagas()->updateOrCreate(
                ['disciplina_id' => Disciplina::where('codigo', $codigo)->value('id')],
                ['quantidade' => $quantidade, 'com_bolsa' => $bolsa],
            );
        }

        $this->grupo($completo, 1, 'Desempenho acadêmico', 60, [
            ['Nota final na disciplina', 40, 'Média final na disciplina (0 a 10) multiplicada por 4.'],
            ['Coeficiente de rendimento (CR)', 30, 'CR (0 a 10) multiplicado por 3.'],
        ]);
        $this->grupo($completo, 2, 'Entrevista', 40, [
            ['Domínio do conteúdo', 25, null],
            ['Didática e comunicação', 25, null],
        ]);

        // 002: rascunho incompleto, para ver a lista de pendências.
        $rascunho = $this->edital('002/2027', 'Seleção de Monitores 2027/2 (rascunho)', $coordenador, $hoje->copy()->addMonths(5));
        $rascunho->vagas()->updateOrCreate(
            ['disciplina_id' => Disciplina::where('codigo', 'SI101')->value('id')],
            ['quantidade' => 1, 'com_bolsa' => false],
        );
        $this->grupo($rascunho, 1, 'Desempenho acadêmico', 60, []); // sem critérios e soma 60
    }

    private function edital(string $numero, string $titulo, User $criador, $inicio): Edital
    {
        $edital = Edital::firstOrNew(['numero' => $numero]);
        $edital->fill([
            'titulo' => $titulo,
            'descricao' => "Edital de exemplo gerado pelo seeder.\nTodos os dados são fictícios.",
            'inscricao_inicio' => $inicio->copy()->setTime(8, 0),
            'inscricao_fim' => $inicio->copy()->addDays(14)->setTime(23, 59),
            'avaliacao_inicio' => $inicio->copy()->addDays(15)->setTime(8, 0),
            'avaliacao_fim' => $inicio->copy()->addDays(20)->setTime(18, 0),
            'resultado_preliminar_em' => $inicio->copy()->addDays(21)->setTime(10, 0),
            'recurso_inicio' => $inicio->copy()->addDays(21)->setTime(10, 0),
            'recurso_fim' => $inicio->copy()->addDays(23)->setTime(23, 59),
            'resultado_final_em' => $inicio->copy()->addDays(26)->setTime(10, 0),
        ]);
        $edital->status ??= StatusEdital::Rascunho;
        $edital->criado_por = $criador->id;
        $edital->save();

        return $edital;
    }

    private function grupo(Edital $edital, int $ordem, string $nome, float $maximo, array $criterios): void
    {
        $grupo = $edital->gruposCriterios()->updateOrCreate(['ordem' => $ordem], ['nome' => $nome, 'pontuacao_maxima' => $maximo]);

        foreach ($criterios as [$nomeCriterio, $maximoCriterio, $orientacao]) {
            $grupo->criterios()->updateOrCreate(
                ['nome' => $nomeCriterio],
                ['pontuacao_maxima' => $maximoCriterio, 'orientacao' => $orientacao],
            );
        }
    }
}
