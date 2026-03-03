<?php

namespace App\Http\Controllers;

use App\Http\Requests\CountryRequest;
use App\Models\Country;
use App\Services\GeoProgressService;
use Illuminate\Http\Request;

class CountryController extends Controller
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
        $query = Country::query();

        if ($search = $request->query('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $countries = $query->withCount('cities')->paginate(15)->withQueryString();

        return view('countries.index', compact('countries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('countries.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CountryRequest $request)
    {
        Country::create($request->validated());
        return redirect()->route('countries.index')->with('success', 'Country created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Country $country)
    {
        // optional: display country details
        return view('countries.show', compact('country'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Country $country)
    {
        return view('countries.edit', compact('country'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CountryRequest $request, Country $country)
    {
        $country->update($request->validated());
        return redirect()->route('countries.index')->with('success', 'Country updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Country $country)
    {
        $country->delete();
        return redirect()->route('countries.index')->with('success', 'Country deleted.');
    }

    /**
     * Toggle completion state for country.
     */
    public function toggleCompletion(Country $country)
    {
        if ($country->is_completed) {
            $this->geoService->unmarkCountry($country);
            session()->flash('success', 'Country marked as not completed.');
        } else {
            try {
                $this->geoService->markCountryCompleted($country);
                session()->flash('success', 'Country marked completed.');
            } catch (\Exception $e) {
                session()->flash('error', $e->getMessage());
            }
        }

        return redirect()->back();
    }
}
