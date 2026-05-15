<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index()
    {
        $media = Media::latest()->paginate(24);
        return view('backend.media.index', compact('media'));
    }

    public function list(Request $request)
    {
        $media = Media::latest();

        if ($request->has('search')) {
            $media->where('filename', 'like', '%' . $request->search . '%');
        }

        return response()->json($media->paginate(24));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'files.*' => 'required|file|mimes:jpg,jpeg,png,webp,gif,mp4,pdf,doc,docx|max:20480',
        ]);

        $uploadedMedia = [];

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $filename = $file->getClientOriginalName();
                $extension = $file->getClientOriginalExtension();
                $mimeType = $file->getMimeType();
                $size = $file->getSize();

                $path = $file->store('media', 'public');

                $media = Media::create([
                    'disk' => 'public',
                    'path' => $path,
                    'filename' => $filename,
                    'extension' => $extension,
                    'mime_type' => $mimeType,
                    'size' => $size,
                ]);

                $uploadedMedia[] = $media;
            }
        }

        return response()->json([
            'message' => 'Files uploaded successfully',
            'data' => $uploadedMedia
        ]);
    }

    public function destroy(Media $media)
    {
        if (Storage::disk($media->disk)->exists($media->path)) {
            Storage::disk($media->disk)->delete($media->path);
        }

        $media->delete();

        return response()->json(['message' => 'Media deleted successfully']);
    }
}
