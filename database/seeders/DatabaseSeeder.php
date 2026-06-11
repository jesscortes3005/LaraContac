<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant; // Asegúrate de que esta línea esté para importar tu modelo

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Crear Empresa 1 (Tenant 1)
        $tenant1 = Tenant::create([
            'id' => 'empresa1',
        ]);
        $tenant1->domains()->create(['domain' => 'empresa1.localhost']);

        // 🚀 Registramos los 10 usuarios falsos DENTRO de la base de datos de la Empresa 1
        $tenant1->run(function () {
            \App\Models\User::factory(10)->create();
        });


        // 2. Crear Empresa 2 (Tenant 2)
        $tenant2 = Tenant::create([
            'id' => 'empresa2',
        ]);
        $tenant2->domains()->create(['domain' => 'empresa2.localhost']);

        // 🚀 Registramos los 5 usuarios falsos DENTRO de la base de datos de la Empresa 2
        $tenant2->run(function () {
            \App\Models\User::factory(5)->create();
        });
    }
}