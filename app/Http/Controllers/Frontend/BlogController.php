<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\Banner;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::where('status', 'published');

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('summary', 'LIKE', "%{$search}%")
                  ->orWhere('content', 'LIKE', "%{$search}%");
            });
        }

        if ($request->has('category')) {
            $categorySlug = $request->get('category');
            $query->whereHas('category', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        $banners = Banner::where('status', true)
            ->where('page_id', 6)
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
            // dd($banners);

        $page = \App\Models\Page::where('slug', 'blog')->first();
        $posts = $query->orderBy('published_at', 'desc')->paginate(9);
        $categories = BlogCategory::where('status', true)->withCount('posts')->get();
        
        return view('frontend.blog.index', compact('posts', 'categories','banners', 'page'));
    }

    public function show($slug)
    {
        $post = BlogPost::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();
            
        $relatedPosts = BlogPost::where('status', 'published')
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->take(3)
            ->get();

        if ($relatedPosts->isEmpty()) {
            $relatedPosts = BlogPost::where('status', 'published')
                ->where('id', '!=', $post->id)
                ->take(3)
                ->get();
        }

        $categories = BlogCategory::where('status', true)->withCount('posts')->get();
            
        return view('frontend.blog.show', compact('post', 'relatedPosts', 'categories'));
    }
}
