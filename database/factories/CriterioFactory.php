<?php

namespace Database\Factories;

use App\Models\Criterio;
use App\Models\GrupoCriterio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Criterio>
 */
class CriterioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'grupo_criterio_id' => GrupoCriterio::factory(),
            'nome' => ucfirst(fake()->words(2, true)),
            'pontuacao_maxima' => 25,
            'orientacao' => null,
        ];
    }
}
