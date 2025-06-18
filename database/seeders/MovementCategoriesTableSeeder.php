<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MovementCategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('movement_categories')->insert([
            ['id' => 1, 'name' => 'Traslado', 'description' => 'Traslado entre kioskos'],
            ['id' => 2, 'name' => 'Ingreso Directo', 'description' => 'Ingreso directo de productos'],
            ['id' => 3, 'name' => 'Salida Directa', 'description' => 'Salida directa de productos'],
        ]);
    }
}
