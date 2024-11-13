<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use PHPUnit\TextUI\XmlConfiguration\Group;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            FamilySeeder::class,
            LineSeeder::class,
            GroupSeeder::class,
            UnitSeeder::class,
            CategorySeeder::class,
            ProductGroupSeeder::class,
            UserSeeder::class,
        ]);
    }
}
