<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|min:10',
        ]);

        \App\Models\Review::create([
            'product_id' => $request->product_id,
            'customer_id' => \Illuminate\Support\Facades\Auth::guard('buyer')->id(),
            'rating' => $request->rating,
            'review' => $request->review,
            'status' => 'pending', // Reviews need approval by default
        ]);

        return back()->with('success', 'Your review has been submitted and is pending approval.');
    }
}
