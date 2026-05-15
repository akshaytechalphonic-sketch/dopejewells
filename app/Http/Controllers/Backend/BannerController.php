<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('sort_order')->paginate(15);
        return view('backend.banners.index', compact('banners'));
    }

    public function create()
    {
        $pages=Page::Active()->get();
       
        return view('backend.banners.create',compact('pages'));
    }

    public function store(Request $request)
    {
        // dd($request);
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'cta_text' => 'nullable|string|max:100',
            'cta_link' => 'nullable|string|max:255',
            'image_id' => 'nullable|exists:media,id',
            'video_id' => 'nullable|exists:media,id',
            'position' => 'required|in:top,middle,sidebar,footer',
            'device' => 'required|in:all,desktop,mobile',
            // 'page_type' => 'required|string',
            'page_id' => 'nullable|integer',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'sort_order' => 'integer',
            'status' => 'boolean',
        ]);

        $validated['image_path'] = null;
        if ($request->filled('image_id')) {
            $media = \App\Models\Media::find($request->image_id);
            if ($media) $validated['image_path'] = $media->path;
        }

        $validated['video_path'] = null;
        if ($request->filled('video_id')) {
            $media = \App\Models\Media::find($request->video_id);
            if ($media) $validated['video_path'] = $media->path;
        }

        Banner::create($validated);
        Cache::forget('homepage_data');

        return redirect()->route('admin.banners.index')->with('success', 'Banner created successfully.');
    }

    public function edit(Banner $banner)
    {
       
        $pages=Page::Active()->get();
       
        return view('backend.banners.edit', compact('banner','pages'));
    }

    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'cta_text' => 'nullable|string|max:100',
            'cta_link' => 'nullable|string|max:255',
            'image_id' => 'nullable|exists:media,id',
            'video_id' => 'nullable|exists:media,id',
            'position' => 'required|in:top,middle,sidebar,footer',
            'device' => 'required|in:all,desktop,mobile',
            // 'page_type' => 'required|string',
            'page_id' => 'required|integer',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'sort_order' => 'integer',
            'status' => 'boolean',
        ]);

        $validated['image_path'] = null;
        if ($request->filled('image_id')) {
            $media = \App\Models\Media::find($request->image_id);
            if ($media) $validated['image_path'] = $media->path;
        }

        $validated['video_path'] = null;
        if ($request->filled('video_id')) {
            $media = \App\Models\Media::find($request->video_id);
            if ($media) $validated['video_path'] = $media->path;
        }

        $banner->update($validated);
        Cache::forget('homepage_data');

        return redirect()->route('admin.banners.index')->with('success', 'Banner updated successfully.');
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();
        Cache::forget('homepage_data');
        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted successfully.');
    }
}
