<?php

namespace App\Http\Controllers;

use App\Http\Requests\TownRequest;
use App\Models\Town;
use App\Models\City;
use App\Models\Country;
use App\Services\GeoProgressService;
use Illuminate\Http\Request;

class TownController extends Controller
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
        $query = Town::with('city.country');

        if ($search = $request->query('search')) {
            $query->where('name', 'like', "%{$search}%");
        }
        if ($status = $request->query('status')) {
            if ($status === 'completed') {
                $query->where('is_completed', true);
            } elseif ($status === 'pending') {
                $query->where('is_completed', false);
            }
        }

        $towns = $query->paginate(15)->withQueryString();

        return view('towns.index', compact('towns'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cities = City::with('country')->orderBy('name')->get();
        return view('towns.create', compact('cities'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TownRequest $request)
    {
        Town::create($request->validated());
        return redirect()->route('towns.index')->with('success', 'Town created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Town $town)
    {
        return view('towns.show', compact('town'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Town $town)
    {
        $cities = City::with('country')->orderBy('name')->get();
        return view('towns.edit', compact('town', 'cities'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TownRequest $request, Town $town)
    {
        $town->update($request->validated());
        return redirect()->route('towns.index')->with('success', 'Town updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Town $town)
    {
        $town->delete();
        return redirect()->route('towns.index')->with('success', 'Town deleted.');
    }

    public function toggleCompletion(Town $town)
    {
        if ($town->is_completed) {
            $this->geoService->unmarkTown($town);
            session()->flash('success', 'Town marked as not completed.');
        } else {
            $this->geoService->markTownCompleted($town);
            session()->flash('success', 'Town marked completed.');
        }
        return redirect()->back();
    }
}
