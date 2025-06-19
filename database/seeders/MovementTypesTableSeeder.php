<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MovementTypesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('movement_types')->insert([
            ['id' => 1, 'category_id' => 1, 'name' => 'Traslado entre kioskos'],
            ['id' => 2, 'category_id' => 2, 'name' => 'Ingreso directo'],
            ['id' => 3, 'category_id' => 3, 'name' => 'Salida por cumpleaños'],
            ['id' => 4, 'category_id' => 3, 'name' => 'Salida por vencimiento'],
            ['id' => 5, 'category_id' => 3, 'name' => 'Salida por producto en mal estado'],
            ['id' => 6, 'category_id' => 3, 'name' => 'Salida a Jockey'],
        ]);
    }
}
