<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Crear usuario administrador por defecto
        User::create([
            'rut' => '12345678-9',
            'nombre' => 'Admin',
            'apellido' => 'Sistema',
            'email' => 'admin@ventasfix.cl',
            'password' => Hash::make('password123'),
        ]);
    }
}
