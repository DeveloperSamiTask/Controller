<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('categories')->insert([
            ['code' => '01', 'name' => 'INSUMO'],
            ['code' => '02', 'name' => 'PRODUCTO VENTA'],
            ['code' => '03', 'name' => 'CONSUMO INTERNO'],
        ]);
    }
}
