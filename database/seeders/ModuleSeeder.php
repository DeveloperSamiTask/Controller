<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Module::create([
            'code' => '01', 'name' => 'MODULO 1',
        ]);
        Module::create([
            'code' => '01', 'name' => 'MODULO 2',
        ]);
        Module::create([
            'code' => '01', 'name' => 'MODULO 3',
        ]);
        Module::create([
            'code' => '01', 'name' => 'INSUMO',
        ]);
    }
}
