<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ReturnReason;
use Illuminate\Http\Request;

class ReturnReasonController extends Controller
{
    public function index(Request $request)
    {
        $query = ReturnReason::query();
        if ($request->search) {
            $query->where('title', 'like', "%{$request->search}%");
        }
        $records = $query->orderBy('id', 'desc')->paginate(20);
        return view('backend.masters.return_reasons.index', compact('records'));
    }

    public function create()
    {
        return view('backend.masters.return_reasons.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:return,replacement,both',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        ReturnReason::create($data);
        return redirect()->route('admin.return-reasons.index')->with('success', 'Return Reason created successfully.');
    }

    public function edit(ReturnReason $returnReason)
    {
        return view('backend.masters.return_reasons.form', ['record' => $returnReason]);
    }

    public function update(Request $request, ReturnReason $returnReason)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:return,replacement,both',
            'is_active' => 'boolean'
        ]);
        $data['is_active'] = $request->has('is_active');
        $returnReason->update($data);
        return redirect()->route('admin.return-reasons.index')->with('success', 'Return Reason updated successfully.');
    }

    public function destroy(ReturnReason $returnReason)
    {
        $returnReason->delete();
        return redirect()->route('admin.return-reasons.index')->with('success', 'Return Reason deleted successfully.');
    }
}
