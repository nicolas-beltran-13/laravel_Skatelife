<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductoSeeder extends Seeder
{
    public function run()
    {
        // Assuming categories have been seeded and have IDs 1, 2, 3 respectively
        DB::table('productos')->insert([
            [
                'nombreproducto' => 'Zapatillas Skater',
                'precio' => 210000,
                'imagen' => 'product-5.jpg',
                'cantidad' => 50,
                'informacion' => 'Zapatillas diseñadas para el máximo rendimiento y estilo en la patineta.',
                'categoria_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombreproducto' => 'Gorra Snapback',
                'precio' => 65000,
                'imagen' => 'product-1.jpg',
                'cantidad' => 100,
                'informacion' => 'Gorra estilo snapback para un look urbano y casual.',
                'categoria_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombreproducto' => 'Mochila',
                'precio' => 130000,
                'imagen' => 'product-2.jpg',
                'cantidad' => 75,
                'informacion' => 'Mochila resistente y espaciosa para llevar todo lo que necesitas.',
                'categoria_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombreproducto' => 'Camisa Oversize',
                'precio' => 70000,
                'imagen' => 'product-3.jpg',
                'cantidad' => 60,
                'informacion' => 'Camisa oversize cómoda y a la moda para un estilo relajado.',
                'categoria_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombreproducto' => 'Rodilleras Pro',
                'precio' => 45000,
                'imagen' => 'product-4.jpg',
                'cantidad' => 40,
                'informacion' => 'Rodilleras profesionales para protección durante el skate.',
                'categoria_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
