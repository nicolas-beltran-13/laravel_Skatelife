<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;

class UsuarioSeeder extends Seeder
{
    public function run()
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
