<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->paginate(12);
        return view('admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'required|in:foto,video',
            'file'        => 'required|file|mimes:jpg,jpeg,png,webp,mp4,mov,avi|max:51200', // 50MB
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240', // 10MB (opsional)
]);

        $path = $request->file('file')->store('gallery', 'public');

        $thumbPath = null;
            if ($request->type === 'video' && $request->hasFile('thumbnail')) {
            $thumbPath = $request->file('thumbnail')->store('gallery/thumbs', 'public');
        }

        Gallery::create([
            'title'       => $request->title,
            'description' => $request->description,
            'type'        => $request->type,
            'file'        => $path,
            'thumbnail'   => $request->type === 'video' ? $thumbPath : $path,
        ]);


        return redirect()->route('admin.gallery.index')->with('success', 'Gallery berhasil ditambahkan');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->file) {
            Storage::disk('public')->delete($gallery->file);
        }
        if ($gallery->thumbnail) {
            Storage::disk('public')->delete($gallery->thumbnail);
        }
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery berhasil dihapus');
    }
}
