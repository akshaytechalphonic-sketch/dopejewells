<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\TaxGroup;
use Illuminate\Http\Request;

class TaxGroupController extends Controller
{
    public function index(Request $request)
    {
        $query = TaxGroup::query();
        if ($request->search) {
            $query->where('name', 'like', "%{$request->search}%");
        }
        $records = $query->orderBy('name', 'asc')->simplePaginate(50);
        return view('backend.masters.tax_groups.index', compact('records'));
    }

    public function create()
    {
        return view('backend.masters.tax_groups.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:tax_groups,name',
            'cgst' => 'required|numeric|min:0',
            'sgst' => 'required|numeric|min:0',
            'igst' => 'required|numeric|min:0',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        TaxGroup::create($data);
        return redirect()->route('admin.tax-groups.index')->with('success', 'Tax Group created successfully.');
    }

    public function edit(TaxGroup $tax_group)
    {
        return view('backend.masters.tax_groups.form', ['record' => $tax_group]);
    }

    public function update(Request $request, TaxGroup $tax_group)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:tax_groups,name,'.$tax_group->id,
            'cgst' => 'required|numeric|min:0',
            'sgst' => 'required|numeric|min:0',
            'igst' => 'required|numeric|min:0',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        $tax_group->update($data);
        return redirect()->route('admin.tax-groups.index')->with('success', 'Tax Group updated successfully.');
    }

    public function destroy(TaxGroup $tax_group)
    {
        $tax_group->delete();
        return redirect()->route('admin.tax-groups.index')->with('success', 'Tax Group deleted successfully.');
    }
}
