<?php

namespace Database\Factories;

use App\Models\Curso;
use App\Models\Disciplina;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Disciplina>
 */
class DisciplinaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'curso_id' => Curso::factory(),
            'codigo' => strtoupper(fake()->unique()->bothify('???###')),
            'nome' => ucfirst(fake()->unique()->words(3, true)),
            'periodo' => fake()->numberBetween(1, 8),
            'ativo' => true,
        ];
    }

    public function inativa(): static
    {
        return $this->state(['ativo' => false]);
    }
}
