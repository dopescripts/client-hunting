<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Country;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $country = Country::first();
        if ($country) {
            City::create(['country_id' => $country->id, 'name' => 'Alpha City']);
            City::create(['country_id' => $country->id, 'name' => 'Beta City']);
        }
    }
}
