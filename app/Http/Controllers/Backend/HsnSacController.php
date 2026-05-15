<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\HsnSac;
use Illuminate\Http\Request;

class HsnSacController extends Controller
{
    public function index(Request $request)
    {
        $query = HsnSac::query();
        if ($request->search) {
            $query->where('code', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
        }
        $records = $query->orderBy('id', 'desc')->simplePaginate(50);
        return view('backend.masters.hsn_sacs.index', compact('records'));
    }

    public function create()
    {
        return view('backend.masters.hsn_sacs.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:255|unique:hsn_sacs,code',
            'description' => 'nullable|string',
            'tax_rate' => 'required|numeric|min:0',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        HsnSac::create($data);
        return redirect()->route('admin.hsn-sacs.index')->with('success', 'HSN/SAC created successfully.');
    }

    public function edit(HsnSac $hsn_sac)
    {
        return view('backend.masters.hsn_sacs.form', ['record' => $hsn_sac]);
    }

    public function update(Request $request, HsnSac $hsn_sac)
    {
        $data = $request->validate([
            'code' => 'required|string|max:255|unique:hsn_sacs,code,'.$hsn_sac->id,
            'description' => 'nullable|string',
            'tax_rate' => 'required|numeric|min:0',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        $hsn_sac->update($data);
        return redirect()->route('admin.hsn-sacs.index')->with('success', 'HSN/SAC updated successfully.');
    }

    public function destroy(HsnSac $hsn_sac)
    {
        $hsn_sac->delete();
        return redirect()->route('admin.hsn-sacs.index')->with('success', 'HSN/SAC deleted successfully.');
    }
}
