<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\KelasSeeder;
use Database\Seeders\UserSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            KelasSeeder::class,
            UserSeeder::class
        ]);
    }
}