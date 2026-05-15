<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\InquiryMail;
use App\Models\Country;
use Illuminate\Support\Facades\Log;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $type = $request->input('type', 'contact');
        
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string',
        ];

        if ($type === 'customization') {
            $rules['jewelry_type'] = 'required|array';
            $rules['stone_type'] = 'required|array';
            $rules['budget'] = 'required|string';
            $rules['metal_type'] = 'required|string';
            $rules['attachments.*'] = 'nullable|file|mimes:jpeg,png,jpg,gif,svg,pdf|max:5120';
        } else {
            $rules['subject'] = 'required|string|max:255';
        }

        $validated = $request->validate($rules);
        $validated['type'] = $type;

        // Handle File Uploads
        if ($request->hasFile('attachments')) {
            $files = [];
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('inquiries', 'public');
                $files[] = $path;
            }
            $validated['attachments'] = $files;
        }

        $inquiry = Inquiry::create($validated);

        // Send Email to Admin
        try {
            $adminEmail = config('mail.from.address');
            Mail::to($adminEmail)->send(new InquiryMail($inquiry));
        } catch (\Exception $e) {
            Log::error('Inquiry Email Error: ' . $e->getMessage());
        }

        return back()->with('success', 'Your inquiry has been submitted successfully. Our team will contact you shortly.');
    }

    public function customize()
    {

       $country=Country::active()->get();
        return view('frontend.pages.customize',compact('country'));
    }
}
