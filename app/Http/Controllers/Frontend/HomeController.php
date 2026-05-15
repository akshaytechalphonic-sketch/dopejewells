<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Page;
use App\Models\BlogPost;

class HomeController extends Controller
{
    public function index()
    {

        $data = \Illuminate\Support\Facades\Cache::remember('homepage_data', 86400, function () {
            return [
                'categories' => Category::whereNotNull('parent_category_id')->with('children')->get(),
                'featuredProducts' => Product::with(['brand', 'categories', 'variants', 'galleries', 'tags'])
                    ->whereHas('tags', function ($q) {
                        $q->where('slug', 'featured');
                    })
                    ->latest()
                    ->take(8)
                    ->get(),

                'topselling' => Product::with(['brand', 'categories', 'variants', 'galleries', 'tags'])
                    ->whereHas('tags', function ($q) {
                        $q->where('slug', 'best-selling');
                    })
                    ->latest()
                    ->take(8)
                    ->get(),


                'banners' => \App\Models\Banner::where('status', true)
                    ->where('page_type', 'index')
                    ->where(function ($query) {
                        $now = now();
                        $query->where(function ($q) use ($now) {
                            $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
                        })->where(function ($q) use ($now) {
                            $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
                        });
                    })
                    ->orderBy('sort_order')
                    ->get()
                    ->groupBy('position'),

                'page' => \App\Models\Page::where('status', true)
                    ->where('slug', 'home')
                    ->with(['sections' => function ($query) {
                        $query->whereIn('type', ['feature_grid', 'image_text'])->orderBy('sort_order');
                    }])
                    ->first(),


                'blogPosts' => BlogPost::with('category')->where('status', 'published')->latest()->take(4)->get()

            ];
        });


        $pagesection = Page::where('status', true)
            ->where('slug', 'home')
            ->with(['sections' => function ($query) {
                $query->where('status', 1)
                    ->orderBy('sort_order');
            }])
                ->first();
              

        $categories = $data['categories'];
        $featuredProducts = $data['featuredProducts'];
        $topselling = $data['topselling'];
        $banners = $data['banners'];
        $blogPosts = $data['blogPosts'];
        $page = $data['page'];
        // dd($page);
       
        $heroBanners = $banners->get('top', collect());
        $promoBanners = $banners->get('middle', collect());

        return view('frontend.home', compact('categories', 'featuredProducts', 'topselling', 'heroBanners', 'promoBanners', 'blogPosts', 'page', 'pagesection'));
    }
}
