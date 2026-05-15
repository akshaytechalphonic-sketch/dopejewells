<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\State;
use App\Models\Country;
use Illuminate\Http\Request;

class StateController extends Controller
{
    public function index(Request $request)
    {
        $query = State::with('country');
        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('code', 'like', "%{$request->search}%");
        }
        $records = $query->orderBy('name', 'asc')->simplePaginate(50);
        return view('backend.masters.states.index', compact('records'));
    }

    public function create()
    {
        $countries = Country::orderBy('name')->get();
        return view('backend.masters.states.form', compact('countries'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'country_id' => 'required|exists:countries,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'gst_code' => 'nullable|string|max:5',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        State::create($data);
        return redirect()->route('admin.states.index')->with('success', 'State created successfully.');
    }

    public function edit(State $state)
    {
        $countries = Country::orderBy('name')->get();
        return view('backend.masters.states.form', ['record' => $state, 'countries' => $countries]);
    }

    public function update(Request $request, State $state)
    {
        $data = $request->validate([
            'country_id' => 'required|exists:countries,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'gst_code' => 'nullable|string|max:5',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        $state->update($data);
        return redirect()->route('admin.states.index')->with('success', 'State updated successfully.');
    }

    public function destroy(State $state)
    {
        $state->delete();
        return redirect()->route('admin.states.index')->with('success', 'State deleted successfully.');
    }
}
