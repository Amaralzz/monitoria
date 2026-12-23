<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Os perfis são necessários em qualquer ambiente.
        $this->call(PerfilSeeder::class);

        // Dados de teste (com senha conhecida e cursos fictícios) nunca entram em produção.
        if (! app()->isProduction()) {
            $this->call([
                UsuarioSeeder::class,
                CursoSeeder::class,
                EditalSeeder::class,
            ]);
        }
    }
}
