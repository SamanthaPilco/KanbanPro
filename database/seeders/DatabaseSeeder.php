<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Llamar al seeder de roles
        $this->call(RoleSeeder::class);

        // Crear un Supervisor de prueba
        User::factory()->create([
            'name' => 'Supervisor User',
            'email' => 'supervisor@example.com',
            'password' => bcrypt('password'), // Contraseña por defecto
            'role_id' => 1, // ID de Supervisor
        ]);

        // Crear un Empleado de prueba
        User::factory()->create([
            'name' => 'Empleado User',
            'email' => 'empleado@example.com',
            'password' => bcrypt('password'),
            'role_id' => 2, // ID de Empleado
        ]);
    }
}
