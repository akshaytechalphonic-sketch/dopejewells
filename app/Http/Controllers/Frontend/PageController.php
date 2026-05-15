<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Banner;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the specified page.
     */
    public function show($slug)
    {
      
        $page = Page::where('slug', $slug)
            ->where('status', 1)
            ->with(['sections' => function($q) {
                $q->orderBy('sort_order', 'asc');
            }])
            ->firstOrFail();

         $banner = Banner::where('status', true)
            ->where('page_id', $page->id)
            ->where(function ($query) {
                $now = now();
                $query->where(function ($q) use ($now) {
                    $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
                })->where(function ($q) use ($now) {
                    $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
                });
            })
            ->orderBy('sort_order')
            ->first();
           
            
        return view('frontend.pages.show', compact('page','banner'));
    }
}
