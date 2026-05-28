<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Creación de un registro estático de prueba
        Product::create([
            'name' => 'Teclado Mecánico Redragon',
            'description' => 'Teclado con switches azules ideal para programar',
            'price' => 350.00
        ]);

        // Creación masiva usando factories
        Product::factory(10)->create();
    }
}
