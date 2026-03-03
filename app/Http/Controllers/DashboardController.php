<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\City;
use App\Models\Town;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalCountries = Country::count();
        $totalCities = City::count();
        $totalTowns = Town::count();
        $completedTowns = Town::where('is_completed', true)->count();
        $completionPercentage = $totalTowns > 0 ? round($completedTowns / $totalTowns * 100, 2) : 0;

        // country overview
        $countries = Country::withCount(['cities', 'cities as completed_cities_count' => function ($q) {
            $q->where('is_completed', true);
        }])->get();

        // next uncompleted town
        $nextTown = Town::where('is_completed', false)
            ->with('city.country')
            ->get()
            ->sortBy([
                fn($t) => $t->city->country->name,
                fn($t) => $t->city->name,
                fn($t) => $t->name,
            ])->first();

        return view('dashboard', compact(
            'totalCountries',
            'totalCities',
            'totalTowns',
            'completedTowns',
            'completionPercentage',
            'countries',
            'nextTown'
        ));
    }
}
