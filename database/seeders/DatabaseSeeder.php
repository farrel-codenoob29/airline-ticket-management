<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\FlightSeeder;
use Database\Seeders\BookingSeeder;
use Database\Seeders\AirportSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            AirportSeeder::class,
            AirlineSeeder::class,
            FlightSeeder::class,
            // BookingSeeder::class,
        ]);
    }
}
