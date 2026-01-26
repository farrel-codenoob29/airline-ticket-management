<?php

namespace Database\Seeders;
use App\Models\Flight;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FlightSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $garuda = \App\Models\Airline::where('code', 'GA')->first()->id;
         $lion = \App\Models\Airline::where('code', 'JT')->first()->id;

         Flight::insert([
            [
                'flight_code' => 'GA123',
                'airline_id' => $garuda,
                'from_airport_id' => 1,
                'to_airport_id' => 2,
                'departure_time' => now()->addDays(1),
                'arrival_time' => now()->addDays(1)->addHours(2),
                'price_economy' => 1500000,
                'price_business' => 3000000,
                'price_first_class' => 5000000,
            ],
            [
                'flight_code' => 'JT456',
                'airline_id' => $lion,
                'from_airport_id' => 2,
                'to_airport_id' => 3,
                'departure_time' => now()->addDays(2),
                'arrival_time' => now()->addDays(2)->addHours(2),
                'price_economy' => 1000000,
                'price_business' => null,
                'price_first_class' => null,
            ]
        ]);
    }
}
