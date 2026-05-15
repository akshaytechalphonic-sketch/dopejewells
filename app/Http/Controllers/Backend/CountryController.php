<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index(Request $request)
    {
        $query = Country::query();
        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('iso_code', 'like', "%{$request->search}%");
        }
        $records = $query->orderBy('name', 'asc')->simplePaginate(50);
        return view('backend.masters.countries.index', compact('records'));
    }

    public function create()
    {
        return view('backend.masters.countries.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'iso_code' => 'required|string|max:10|unique:countries,iso_code',
            'name' => 'required|string|max:255',
            'phone_code' => 'nullable|string|max:20',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        Country::create($data);
        return redirect()->route('admin.countries.index')->with('success', 'Country created successfully.');
    }

    public function edit(Country $country)
    {
        return view('backend.masters.countries.form', ['record' => $country]);
    }

    public function update(Request $request, Country $country)
    {
        $data = $request->validate([
            'iso_code' => 'required|string|max:10|unique:countries,iso_code,'.$country->id,
            'name' => 'required|string|max:255',
            'phone_code' => 'nullable|string|max:20',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        $country->update($data);
        return redirect()->route('admin.countries.index')->with('success', 'Country updated successfully.');
    }

    public function destroy(Country $country)
    {
        $country->delete();
        return redirect()->route('admin.countries.index')->with('success', 'Country deleted successfully.');
    }
}
