<?php

namespace Database\Factories;

use App\Models\Edital;
use App\Models\GrupoCriterio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GrupoCriterio>
 */
class GrupoCriterioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'edital_id' => Edital::factory(),
            'nome' => 'Grupo '.fake()->word(),
            'pontuacao_maxima' => 50,
            'ordem' => fake()->unique()->numberBetween(1, 200),
        ];
    }
}
