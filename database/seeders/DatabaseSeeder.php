<?php
// ===========================================
// SEEDER FILES FOR LARAVEL - SMA HARMONI
// ===========================================

// FILE: database/seeders/DatabaseSeeder.php


namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProgramSeeder::class,
            ScheduleSeeder::class,
            EnrollmentSeeder::class
            
        ]);
    }
}