<?php

namespace App\Services;

use App\Models\Town;
use App\Models\City;
use App\Models\Country;
use Carbon\Carbon;

class GeoProgressService
{
    /**
     * Mark a town completed and set timestamp.
     */
    public function markTownCompleted(Town $town): Town
    {
        $town->is_completed = true;
        $town->completed_at = Carbon::now();
        $town->save();

        // Update parent city/country if needed
        $this->updateCityCompletion($town->city);

        return $town;
    }

    /**
     * Unmark town, clearing completed_at.
     */
    public function unmarkTown(Town $town): Town
    {
        $town->is_completed = false;
        $town->completed_at = null;
        $town->save();

        $this->updateCityCompletion($town->city);

        return $town;
    }

    /**
     * Determine if a city can be marked completed (all its towns finished).
     */
    public function canMarkCityCompleted(City $city): bool
    {
        return $city->towns()->where('is_completed', false)->count() === 0;
    }

    /**
     * Mark a city completed if allowed.
     */
    public function markCityCompleted(City $city): City
    {
        if (! $this->canMarkCityCompleted($city)) {
            throw new \Exception('Cannot complete city with incomplete towns.');
        }

        $city->is_completed = true;
        $city->save();

        $this->updateCountryCompletion($city->country);

        return $city;
    }

    /**
     * Unmark city.
     */
    public function unmarkCity(City $city): City
    {
        $city->is_completed = false;
        $city->save();

        $this->updateCountryCompletion($city->country);

        return $city;
    }

    /**
     * Check if all cities in a country are completed.
     */
    public function canMarkCountryCompleted(Country $country): bool
    {
        return $country->cities()->where('is_completed', false)->count() === 0;
    }

    public function markCountryCompleted(Country $country): Country
    {
        if (! $this->canMarkCountryCompleted($country)) {
            throw new \Exception('Cannot complete country with incomplete cities.');
        }

        $country->is_completed = true;
        $country->save();

        return $country;
    }

    public function unmarkCountry(Country $country): Country
    {
        $country->is_completed = false;
        $country->save();

        return $country;
    }

    protected function updateCityCompletion(City $city): void
    {
        if ($this->canMarkCityCompleted($city)) {
            $city->is_completed = true;
        } else {
            $city->is_completed = false;
        }
        $city->save();

        // propagate to country
        $this->updateCountryCompletion($city->country);
    }

    protected function updateCountryCompletion(Country $country): void
    {
        if ($this->canMarkCountryCompleted($country)) {
            $country->is_completed = true;
        } else {
            $country->is_completed = false;
        }
        $country->save();
    }
}