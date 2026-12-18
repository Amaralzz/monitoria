<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Os perfis são necessários em qualquer ambiente.
        $this->call(PerfilSeeder::class);

        // Usuários de teste (com senha conhecida) nunca entram em produção.
        if (! app()->isProduction()) {
            $this->call(UsuarioSeeder::class);
        }
    }
}
