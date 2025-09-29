<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Usuario::create([
            'numIde' => 123456789,
            'nombre' => 'Test User',
            'apellidos' => 'Test Lastname',
            'fechaNacimiento' => '2000-01-01',
            'edad' => 23,
            'direccion' => 'Test Address',
            'telefono' => 1234567890,
            'correo' => 'test@example.com',
            'contrasena' => bcrypt('password'),
        ]);
    }
}
