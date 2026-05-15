<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Vendor;
use App\Models\Store;
use App\Models\VendorDocument;
use App\Models\VendorBankAccount;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VendorOnboardingController extends Controller
{
    public function show()
    {
        $vendor = Auth::guard('seller')->user()->load(['store', 'bankAccount', 'documents']);
        
        if ($vendor->status === 'active') {
            return redirect()->route('seller.dashboard');
        }

        $step = $vendor->onboarding_step;
        
        return view('auth.seller-onboarding', compact('vendor', 'step'));
    }

    public function update(Request $request)
    {
        $vendor = Auth::guard('seller')->user();
        $step = $request->input('step');

        switch ($step) {
            case 2: // Business Information
                $validated = $request->validate([
                    'business_type' => 'required|in:Individual,Company',
                    'gst_number' => 'nullable|string|max:15',
                    'pan_number' => 'required|string|max:10',
                ]);
                $vendor->update($validated);
                $vendor->onboarding_step = 3;
                break;

            case 3: // KYC & Documents
                // Handled via separate AJAX upload for immediate preview
                $vendor->onboarding_step = 4;
                break;

            case 4: // Bank Details
                $validated = $request->validate([
                    'account_holder_name' => 'required|string|max:255',
                    'account_number' => 'required|string|max:50',
                    'ifsc_code' => 'required|string|max:20',
                    'upi_id' => 'nullable|string|max:255',
                ]);
                $vendor->bankAccount()->updateOrCreate(['vendor_id' => $vendor->id], $validated);
                $vendor->onboarding_step = 5;
                break;

            case 5: // Store Setup
                $validated = $request->validate([
                    'store_name' => 'required|string|max:255',
                    'store_description' => 'required|string',
                    'pickup_address' => 'required|string',
                    'city' => 'required|string',
                    'state' => 'required|string',
                    'zip' => 'required|string|max:20',
                    'country' => 'required|string',
                ]);
                
                $vendor->store()->updateOrCreate(['vendor_id' => $vendor->id], [
                    'name' => $validated['store_name'],
                    'slug' => Str::slug($validated['store_name']),
                    'description' => $validated['store_description'],
                    'pickup_address' => $validated['pickup_address'],
                    'city' => $validated['city'],
                    'state' => $validated['state'],
                    'zip' => $validated['zip'],
                    'country' => $validated['country'],
                ]);
                $vendor->onboarding_step = 6;
                break;

            case 6: // Review & Submit
                $vendor->status = 'pending_approval'; // New status for admin review
                $vendor->onboarding_completed_at = now();
                $vendor->onboarding_step = 7; // Final step / Waiting for approval
                break;
        }

        $vendor->save();

        return response()->json([
            'success' => true,
            'next_step' => $vendor->onboarding_step,
            'message' => 'Progress saved successfully.'
        ]);
    }

    public function uploadDocument(Request $request)
    {
        $request->validate([
            'document_type' => 'required|in:pan_card,gst_certificate,id_proof',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB limit
        ]);

        $vendor = Auth::guard('seller')->user();
        $file = $request->file('file');
        $path = $file->store('vendor_documents/' . $vendor->id, 'public');

        $document = $vendor->documents()->updateOrCreate(
            ['document_type' => $request->document_type],
            [
                'file_path' => $path,
                'status' => 'pending'
            ]
        );

        return response()->json([
            'success' => true,
            'file_url' => asset('storage/' . $path),
            'document_id' => $document->id
        ]);
    }
}
