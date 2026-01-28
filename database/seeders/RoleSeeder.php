<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Aseguramos que los roles existan con los IDs esperados
        // ID 1: Supervisor
        DB::table('roles')->updateOrInsert(
            ['id' => 1],
            ['nombre' => 'Supervisor', 'created_at' => now(), 'updated_at' => now()]
        );

        // ID 2: Empleado
        DB::table('roles')->updateOrInsert(
            ['id' => 2],
            ['nombre' => 'Empleado', 'created_at' => now(), 'updated_at' => now()]
        );
    }
}
