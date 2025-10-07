<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear solo el usuario administrador
        User::create([
            'nombre_completo' => 'Administrador',
            'dni' => '12345678',
            'email' => 'admin@example.com',
            'usuario' => 'admin',
            'password' => Hash::make('admin123'),
            'role_id' => 1, // Rol de administrador
        ]);
    }
}
