<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Crear Empresa 1 (Tenant 1)
        // Al crearse, el TenancyServiceProvider ejecutará automáticamente MigrateDatabase.
        $tenant1 = Tenant::create([
            'id' => 'empresa1',
        ]);
        $tenant1->domains()->create(['domain' => 'empresa1.localhost']);

        // 🚀 Inicializamos manualmente el contexto para insertar los datos sin disparar hooks de migración
        tenancy()->initialize($tenant1);

        User::factory(10)->create()->each(function ($user) {
            \App\Models\Image::factory()->create([
                'imageable_id' => $user->id,
                'imageable_type' => User::class,
            ]);
        });

        // Finalizamos el contexto del primer tenant
        tenancy()->end();


        // 2. Crear Empresa 2 (Tenant 2)
        $tenant2 = Tenant::create([
            'id' => 'empresa2',
        ]);
        $tenant2->domains()->create(['domain' => 'empresa2.localhost']);

        // 🚀 Inicializamos manualmente el contexto del segundo tenant
        tenancy()->initialize($tenant2);

        User::factory(5)->create()->each(function ($user) {
            \App\Models\Image::factory()->create([
                'imageable_id' => $user->id,
                'imageable_type' => User::class,
            ]);
        });

        // Finalizamos el contexto para regresar a la base central
        tenancy()->end();
    }
}