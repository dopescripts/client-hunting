<?php

namespace App\Http\Controllers;

use App\Http\Requests\CityRequest;
use App\Models\City;
use App\Models\Country;
use App\Services\GeoProgressService;
use Illuminate\Http\Request;

class CityController extends Controller
{
    protected GeoProgressService $geoService;

    public function __construct(GeoProgressService $geoService)
    {
        $this->middleware(['auth']);
        $this->geoService = $geoService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = City::with('country')->withCount('towns');

        if ($search = $request->query('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($countryId = $request->query('country_id')) {
            $query->where('country_id', $countryId);
        }

        $cities = $query->paginate(15)->withQueryString();
        $countries = Country::orderBy('name')->get();

        return view('cities.index', compact('cities', 'countries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $countries = Country::orderBy('name')->get();
        return view('cities.create', compact('countries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CityRequest $request)
    {
        City::create($request->validated());
        return redirect()->route('cities.index')->with('success', 'City created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(City $city)
    {
        return view('cities.show', compact('city'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(City $city)
    {
        $countries = Country::orderBy('name')->get();
        return view('cities.edit', compact('city', 'countries'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());
        return redirect()->route('cities.index')->with('success', 'City updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(City $city)
    {
        $city->delete();
        return redirect()->route('cities.index')->with('success', 'City deleted.');
    }

    public function toggleCompletion(City $city)
    {
        if ($city->is_completed) {
            $this->geoService->unmarkCity($city);
            session()->flash('success', 'City marked as not completed.');
        } else {
            try {
                $this->geoService->markCityCompleted($city);
                session()->flash('success', 'City marked completed.');
            } catch (\Exception $e) {
                session()->flash('error', $e->getMessage());
            }
        }
        return redirect()->back();
    }
}
