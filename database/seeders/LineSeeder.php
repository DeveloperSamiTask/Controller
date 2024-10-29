<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('lines')->insert([
            ['family_code' => '01', 'code' => '001', 'name' => 'BEBIDAS ALCOHOLICAS'],
            ['family_code' => '01', 'code' => '002', 'name' => 'BEBIDAS NO ALCOHOLICAS'],
            ['family_code' => '02', 'code' => '003', 'name' => 'AVICOLAS'],
            ['family_code' => '02', 'code' => '004', 'name' => 'CARNES'],
            ['family_code' => '02', 'code' => '005', 'name' => 'EMBUTIDOS'],
            ['family_code' => '02', 'code' => '006', 'name' => 'FRUTAS'],
            ['family_code' => '02', 'code' => '007', 'name' => 'GOLOSINAS'],
            ['family_code' => '02', 'code' => '008', 'name' => 'ABARROTES'],
            ['family_code' => '02', 'code' => '009', 'name' => 'PANISTERIA'],
            ['family_code' => '02', 'code' => '010', 'name' => 'PAPAS'],
            ['family_code' => '02', 'code' => '011', 'name' => 'GELATERIA'],
            ['family_code' => '02', 'code' => '012', 'name' => 'VERDURAS'],
            ['family_code' => '03', 'code' => '013', 'name' => 'ACTIVOS DE COCINA'],
            ['family_code' => '03', 'code' => '014', 'name' => 'ECONOMATOS'],
            ['family_code' => '04', 'code' => '015', 'name' => 'ARTICULOS DE BOTIQUIN E HIGIENE'],
            ['family_code' => '04', 'code' => '016', 'name' => 'UTILES DE LIMPIEZA'],
            ['family_code' => '05', 'code' => '017', 'name' => 'DECORACION Y ACCESORIOS PARA CUMPLEAÑOS'],
            ['family_code' => '05', 'code' => '018', 'name' => 'MENAJE DESCARTABLE PERSONALIZADO'],
            ['family_code' => '06', 'code' => '019', 'name' => 'PISCINA'],
            ['family_code' => '06', 'code' => '020', 'name' => 'ADMINISTRATIVO'],
            ['family_code' => '07', 'code' => '021', 'name' => 'PELUCHES'],
            ['family_code' => '07', 'code' => '022', 'name' => 'JUGUETES'],
            ['family_code' => '07', 'code' => '023', 'name' => 'DISEÑO'],
            ['family_code' => '08', 'code' => '024', 'name' => 'SERVICIOS'],
            ['family_code' => '08', 'code' => '025', 'name' => 'MANTENIMIENTO'],
            ['family_code' => '08', 'code' => '026', 'name' => 'ANIMALES'],
            ['family_code' => '08', 'code' => '027', 'name' => 'SERVICIOS BASICOS'],
            ['family_code' => '08', 'code' => '028', 'name' => 'OTROS SERVICIOS EMPRESARIALES'],
            ['family_code' => '08', 'code' => '029', 'name' => 'ALQUILER'],
            ['family_code' => '08', 'code' => '030', 'name' => 'PUBLICIDAD'],
            ['family_code' => '08', 'code' => '031', 'name' => 'TRANSPORTE'],
            ['family_code' => '08', 'code' => '032', 'name' => 'SEGUROS'],
            ['family_code' => '08', 'code' => '033', 'name' => 'SERVICIOS OPERACIONALES'],
            ['family_code' => '08', 'code' => '034', 'name' => 'GERENCIAL'],
            ['family_code' => '08', 'code' => '035', 'name' => 'SEGURIDAD'],
            ['family_code' => '09', 'code' => '036', 'name' => 'ART COSTO SERV'],
            ['family_code' => '09', 'code' => '037', 'name' => 'UNIFORME'],
            ['family_code' => '09', 'code' => '038', 'name' => 'ENSERES'],
            ['family_code' => '10', 'code' => '039', 'name' => 'CONSUMO ANIMALES'],
            ['family_code' => '10', 'code' => '040', 'name' => 'ACTIVO - ANIMALES REAL'],
            ['family_code' => '11', 'code' => '041', 'name' => 'IMPUESTO'],
            ['family_code' => '11', 'code' => '042', 'name' => 'MULTAS'],
            ['family_code' => '12', 'code' => '043', 'name' => 'EQUIPOS'],
            ['family_code' => '12', 'code' => '044', 'name' => 'MUEBLES'],
            ['family_code' => '12', 'code' => '045', 'name' => 'PLANTAS'],
        ]);
    }
}
