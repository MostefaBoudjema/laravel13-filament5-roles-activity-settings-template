<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class GeographySeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            WilayasTableSeeder::class,
            DairasTableSeeder::class,
            CommunesTableSeeder::class,
        ]);
    }
}
