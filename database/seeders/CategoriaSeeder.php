<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run()
    {
        DB::table('categorias')->insert([
            [
                'NombreCategoria' => 'Zapatillas',
                'talla' => '38-42',
                'colores' => 'Negro, Blanco, Gris, Azul Marino',
                'modelo' => 'Skater Classic',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'NombreCategoria' => 'Ropa',
                'talla' => 'S-XL',
                'colores' => 'Negro, Blanco, Rojo',
                'modelo' => 'Streetwear',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'NombreCategoria' => 'Accesorios',
                'talla' => '',
                'colores' => 'Varios',
                'modelo' => 'General',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
