<?php

namespace Database\Seeders;

use App\Models\Curso;
use App\Models\Disciplina;
use Illuminate\Database\Seeder;

/**
 * Cursos e disciplinas de exemplo (fictícios). Pode rodar várias vezes sem duplicar.
 */
class CursoSeeder extends Seeder
{
    public function run(): void
    {
        $dados = [
            ['sigla' => 'SI', 'nome' => 'Sistemas de Informação', 'disciplinas' => [
                ['SI101', 'Algoritmos e Programação', 1],
                ['SI102', 'Fundamentos de Matemática', 1],
                ['SI201', 'Estruturas de Dados', 2],
                ['SI301', 'Banco de Dados', 3],
                ['SI302', 'Engenharia de Software', 3],
            ]],
            ['sigla' => 'MAT', 'nome' => 'Matemática', 'disciplinas' => [
                ['MAT101', 'Cálculo I', 1],
                ['MAT102', 'Geometria Analítica', 1],
                ['MAT201', 'Cálculo II', 2],
            ]],
        ];

        foreach ($dados as $item) {
            $curso = Curso::updateOrCreate(['sigla' => $item['sigla']], ['nome' => $item['nome']]);

            foreach ($item['disciplinas'] as [$codigo, $nome, $periodo]) {
                Disciplina::updateOrCreate(
                    ['curso_id' => $curso->id, 'codigo' => $codigo],
                    ['nome' => $nome, 'periodo' => $periodo],
                );
            }
        }
    }
}
