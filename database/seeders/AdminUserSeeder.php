<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = [
            [
                'numIde' => 111111111,
                'nombre' => 'Nicolas',
                'apellidos' => 'Admin',
                'fechaNacimiento' => '1990-01-01',
                'edad' => 33,
                'direccion' => 'Admin Address',
                'telefono' => 11111111111,
                'correo' => 'nicolas@skatelife.com',
                'contrasena' => Hash::make('skatelife123'),
                'is_admin' => true,
            ],
            [
                'numIde' => 222222222,
                'nombre' => 'Angel',
                'apellidos' => 'Admin',
                'fechaNacimiento' => '1990-01-01',
                'edad' => 33,
                'direccion' => 'Admin Address',
                'telefono' => 22222222222,
                'correo' => 'angel@skatelife.com',
                'contrasena' => Hash::make('skatelife123'),
                'is_admin' => true,
            ],
            [
                'numIde' => 333333333,
                'nombre' => 'Juan Esteban',
                'apellidos' => 'Admin',
                'fechaNacimiento' => '1990-01-01',
                'edad' => 33,
                'direccion' => 'Admin Address',
                'telefono' => 33333333333,
                'correo' => 'juanestaban@skatelife.com',
                'contrasena' => Hash::make('skatelife123'),
                'is_admin' => true,
            ],
        ];

        foreach ($admins as $admin) {
            Usuario::updateOrCreate(
                ['correo' => $admin['correo']],
                $admin
            );
        }
    }
}
