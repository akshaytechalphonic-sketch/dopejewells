<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Vendor;

class AdminVendorApprovalController extends Controller
{
    public function index()
    {
        $vendors = Vendor::where('status', 'pending_approval')->get();
        return view('backend.admin.vendors.index', compact('vendors'));
    }

    public function show(Vendor $vendor)
    {
        $vendor->load(['store', 'bankAccount', 'documents']);
        return view('backend.admin.vendors.show', compact('vendor'));
    }

    public function approve(Vendor $vendor)
    {
        $vendor->update([
            'status' => 'active',
            'onboarding_step' => 7
        ]);
        
        // In a real app, send email notification here
        
        return redirect()->route('admin.vendors.pending')->with('success', 'Vendor approved successfully.');
    }

    public function reject(Request $request, Vendor $vendor)
    {
        $request->validate(['reason' => 'required|string']);
        
        $vendor->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason,
            'onboarding_step' => 6 // Allow them to see the review page and edit
        ]);
        
        // Also update document status if needed, though vendor rejection is usually enough
        $vendor->documents()->update(['status' => 'rejected']);
        
        return redirect()->route('admin.vendors.pending')->with('success', 'Vendor application rejected.');
    }
}
