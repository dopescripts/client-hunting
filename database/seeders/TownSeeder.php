<?php

namespace Database\Seeders;

use App\Models\Town;
use App\Models\City;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TownSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = City::all();
        foreach ($cities as $city) {
            for ($i = 1; $i <= 3; $i++) {
                Town::create([
                    'city_id' => $city->id,
                    'name' => "Town {$i} of {$city->name}",
                ]);
            }
        }
    }
}
