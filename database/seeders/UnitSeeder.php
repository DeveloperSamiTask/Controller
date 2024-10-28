<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('unit_measures')->insert([
            ['code' => 'ATADO', 'name' => 'ATADO'],
            ['code' => 'BALON', 'name' => 'BALON'],
            ['code' => 'BLS', 'name' => 'BOLSA'],   
            ['code' => 'CJA', 'name' => 'CAJA'],
            ['code' => 'GL', 'name' => 'GALON'],
            ['code' => 'KG', 'name' => 'KILO'],
            ['code' => 'MILL', 'name' => 'MILLAR'],
            ['code' => 'PAR', 'name' => 'PAR'],
            ['code' => 'PQT', 'name' => 'PAQUETE'],
            ['code' => 'SCO', 'name' => 'SACO'],
            ['code' => 'TNL', 'name' => 'TALONARIO'],
            ['code' => 'UND', 'name' => 'UNIDAD'],
        ]);
    }
}
