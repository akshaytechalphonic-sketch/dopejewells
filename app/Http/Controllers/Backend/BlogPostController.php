<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class BlogPostController extends Controller
{
    public function index()
    {
        $posts = BlogPost::with('category')->latest()->paginate(15);
        return view('backend.blog_posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = BlogCategory::where('status', 1)->get();
        return view('backend.blog_posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:blog_categories,id',
            'content' => 'required',
            'image_id' => 'nullable|exists:media,id',
        ]);

        $post = new BlogPost($request->all());
        $post->slug = $request->slug ?: Str::slug($request->title);
        $post->author_id = Auth::id();
        
        if ($request->image_id) {
            $media = \App\Models\Media::find($request->image_id);
            $post->featured_image = $media->path;
        }

        $post->save();

        return redirect()->route('admin.blog-posts.index')->with('success', 'Post created successfully.');
    }

    public function edit(BlogPost $blogPost)
    {
        $categories = BlogCategory::where('status', 1)->get();
        return view('backend.blog_posts.edit', compact('blogPost', 'categories'));
    }

    public function update(Request $request, BlogPost $blogPost)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:blog_categories,id',
            'content' => 'required',
            'image_id' => 'nullable|exists:media,id',
        ]);

        $blogPost->fill($request->all());
        $blogPost->slug = $request->slug ?: Str::slug($request->title);
        
        if ($request->image_id) {
            $media = \App\Models\Media::find($request->image_id);
            
            $blogPost->featured_image = $media->path;
        }

        $blogPost->save();

        return redirect()->route('admin.blog-posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(BlogPost $blogPost)
    {
        $blogPost->delete();
        return redirect()->route('admin.blog-posts.index')->with('success', 'Post deleted successfully.');
    }
}
