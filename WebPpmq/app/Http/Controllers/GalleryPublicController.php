<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryPublicController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');

        $query = Gallery::query();

        if (in_array($type, ['foto', 'video'])) {
            $query->where('type', $type);
        }

        $galleries = $query->latest()->paginate(12);

        return view('gallery.index', compact('galleries', 'type'));
    }
    public function show(\App\Models\Gallery $gallery)
{
    return view('gallery.show', compact('gallery'));
}
}
