<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = \App\Models\Review::with(['product', 'customer'])->latest()->paginate(20);
        return view('backend.reviews.index', compact('reviews'));
    }

    public function updateStatus(Request $request, \App\Models\Review $review)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $review->update(['status' => $request->status]);

        return back()->with('success', 'Review status updated successfully.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        \App\Models\Review::create($request->only(['product_id', 'rating', 'review', 'status']));

        return back()->with('success', 'Review added successfully.');
    }

    public function update(Request $request, \App\Models\Review $review)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $review->update($request->only(['rating', 'review', 'status']));

        return back()->with('success', 'Review updated successfully.');
    }

    public function destroy(\App\Models\Review $review)
    {
        $review->delete();
        return back()->with('success', 'Review deleted successfully.');
    }
}
