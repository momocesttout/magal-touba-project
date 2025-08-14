<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PelerinSeeder::class,
            HoraireSeeder::class,
            PointInteretSeeder::class,
            NotificationSeeder::class,
        ]);
    }
}