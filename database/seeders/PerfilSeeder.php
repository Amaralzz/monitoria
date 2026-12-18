<?php

namespace Database\Seeders;

use App\Enums\Perfil;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Cria os 4 perfis do sistema. Pode rodar quantas vezes quiser:
 * findOrCreate não duplica o que já existe.
 */
class PerfilSeeder extends Seeder
{
    public function run(): void
    {
        // A spatie guarda os perfis em cache; limpamos para ela enxergar os novos.
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (Perfil::cases() as $perfil) {
            Role::findOrCreate($perfil->value, 'web');
        }
    }
}
