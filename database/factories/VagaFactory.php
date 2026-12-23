<?php

namespace Database\Factories;

use App\Models\Disciplina;
use App\Models\Edital;
use App\Models\Vaga;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vaga>
 */
class VagaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'edital_id' => Edital::factory(),
            'disciplina_id' => Disciplina::factory(),
            'quantidade' => fake()->numberBetween(1, 3),
            'com_bolsa' => fake()->boolean(),
        ];
    }
}
