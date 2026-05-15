<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Page;

class StaticPageController extends Controller
{
    public function about()
    {
        $page = Page::where('slug', 'about-us')->firstOrFail();
        $banner = $this->getBanner($page->id);
        return view('frontend.pages.about', compact('page', 'banner'));
    }

    public function contact()
    {
        $page = Page::where('slug', 'contact')->first() ?: new Page(['title' => 'Contact Us']);
        $banner = $this->getBanner($page->id ?: 5); 
        return view('frontend.pages.contact', compact('page', 'banner'));
    }

    public function privacy()
    {
        $page = Page::where('slug', 'privacy-policy')->firstOrFail();
        $banner = $this->getBanner($page->id);
        return view('frontend.pages.privacy', compact('page', 'banner'));
    }

    public function terms()
    {
        $page = Page::where('slug', 'return-refund-policy')->firstOrFail();
        $banner = $this->getBanner($page->id);
        return view('frontend.pages.terms', compact('page', 'banner'));
    }

    private function getBanner($pageId)
    {
        return Banner::where('status', true)
            ->where('page_id', $pageId)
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
    }
}
