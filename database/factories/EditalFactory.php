<?php

namespace Database\Factories;

use App\Enums\StatusEdital;
use App\Models\Edital;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Edital>
 */
class EditalFactory extends Factory
{
    /** Calendário válido: inscrições abrem daqui a 7 dias, e cada fase vem depois da anterior. */
    public function definition(): array
    {
        $inicio = now()->addDays(7)->setTime(8, 0);

        return [
            'numero' => sprintf('%03d/%d', fake()->unique()->numberBetween(1, 999), $inicio->year),
            'titulo' => 'Seleção de Monitores '.fake()->words(2, true),
            'descricao' => null,
            'status' => StatusEdital::Rascunho,
            'inscricao_inicio' => $inicio,
            'inscricao_fim' => $inicio->copy()->addDays(10)->setTime(23, 59),
            'avaliacao_inicio' => $inicio->copy()->addDays(11)->setTime(8, 0),
            'avaliacao_fim' => $inicio->copy()->addDays(15)->setTime(18, 0),
            'resultado_preliminar_em' => $inicio->copy()->addDays(16)->setTime(10, 0),
            'recurso_inicio' => $inicio->copy()->addDays(16)->setTime(10, 0),
            'recurso_fim' => $inicio->copy()->addDays(18)->setTime(23, 59),
            'resultado_final_em' => $inicio->copy()->addDays(21)->setTime(10, 0),
            'criado_por' => User::factory(),
        ];
    }

    public function publicado(): static
    {
        return $this->state(['status' => StatusEdital::Publicado, 'publicado_em' => now()]);
    }
}
