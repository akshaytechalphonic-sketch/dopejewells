<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function getStates($countryId)
    {
        $country = Country::findOrFail($countryId);
        $states = $country->states()->where('is_active', true)->orderBy('name')->get(['id', 'name']);
        return response()->json($states);
    }
}
