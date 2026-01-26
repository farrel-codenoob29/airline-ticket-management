<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AirlineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Airline::insert([
            [
                'code' => 'GA',
                'name' => 'Garuda Indonesia',
                'country' => 'Indonesia',
                'capacity_economy' => 100,
                'capacity_business' => 40,
                'capacity_first_class' => 10,
                'total_capacity' => 150,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'JT',
                'name' => 'Lion Air',
                'country' => 'Indonesia',
                'capacity_economy' => 180,
                'capacity_business' => null,
                'capacity_first_class' => null,
                'total_capacity' => 180,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'SQ',
                'name' => 'Singapore Airlines',
                'country' => 'Singapore',
                'capacity_economy' => 120,
                'capacity_business' => 50,
                'capacity_first_class' => 30,
                'total_capacity' => 200,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
