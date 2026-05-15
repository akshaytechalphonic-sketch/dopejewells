<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Uom;
use Illuminate\Http\Request;

class UomController extends Controller
{
    public function index(Request $request)
    {
        $query = Uom::query();
        if ($request->search) {
            $query->where('code', 'like', "%{$request->search}%")
                  ->orWhere('name', 'like', "%{$request->search}%");
        }
        $records = $query->orderBy('id', 'desc')->simplePaginate(50);
        return view('backend.masters.uoms.index', compact('records'));
    }

    public function create()
    {
        return view('backend.masters.uoms.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:uoms,code',
            'name' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        Uom::create($data);
        return redirect()->route('admin.uoms.index')->with('success', 'UOM created successfully.');
    }

    public function edit(Uom $uom)
    {
        return view('backend.masters.uoms.form', ['record' => $uom]);
    }

    public function update(Request $request, Uom $uom)
    {
        $data = $request->validate([
            'code' => 'required|string|max:50|unique:uoms,code,'.$uom->id,
            'name' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        $uom->update($data);
        return redirect()->route('admin.uoms.index')->with('success', 'UOM updated successfully.');
    }

    public function destroy(Uom $uom)
    {
        $uom->delete();
        return redirect()->route('admin.uoms.index')->with('success', 'UOM deleted successfully.');
    }
}
