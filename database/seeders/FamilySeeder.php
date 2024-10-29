<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FamilySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('families')->insert([
            ['code' => '01', 'name' => 'BEBIDAS', 'description' => 'Incluye todo tipo de bebidas'],
            ['code' => '02', 'name' => 'INSUMOS', 'description' => 'Materiales necesarios para producción'],
            ['code' => '03', 'name' => 'INTANGIBLES', 'description' => 'Activos no tangibles'],
            ['code' => '04', 'name' => 'LIMPIEZA, HIGIENE Y SALUD', 'description' => 'Productos de limpieza y salud'],
            ['code' => '05', 'name' => 'UTILERIA Y MENAJE', 'description' => 'Utensilios y accesorios de uso común'],
            ['code' => '06', 'name' => 'ROPA - CALZADO - OTROS', 'description' => 'Prendas de vestir'],
            ['code' => '07', 'name' => 'PELUCHES - JUGUETES - PUBLICIDAD', 'description' => 'Artículos de juguetería y publicidad'],
            ['code' => '08', 'name' => 'SERVICIOS', 'description' => 'Servicios diversos'],
            ['code' => '09', 'name' => 'ARTICULOS', 'description' => 'Varios artículos en general'],
            ['code' => '10', 'name' => 'ANIMALES', 'description' => 'Animales para exhibición'],
            ['code' => '11', 'name' => 'IMPUESTO E INTERESES', 'description' => 'Gastos en impuestos e intereses'],
            ['code' => '12', 'name' => 'EQUIPO', 'description' => 'Equipos y maquinaria'],
        ]);
    }
}
