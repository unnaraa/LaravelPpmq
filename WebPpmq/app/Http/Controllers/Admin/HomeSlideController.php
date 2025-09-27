<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeLandingPage;
use App\Models\HomeSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeSlideController extends Controller
{
    // Menampilkan daftar Slide dengan pagination
    public function index()
    {
        // Ambil data dengan paginasi dan relasi dengan HomeLandingPage
        $slides = HomeSlide::with('home')->orderBy('home_id')->orderBy('order')->paginate(50);
        return view('admin.home_slide.index', compact('slides'));
    }

    // Menampilkan form untuk membuat Slide baru
public function create()
{
    $homes = HomeLandingPage::pluck('title', 'id');
    return view('admin.home_slide.create', compact('homes'));
}

    // Menyimpan Slide baru
    public function store(Request $request)
    {
        // Validasi data
        $data = $request->validate([
            'home_id'     => ['required', 'exists:home_landing_pages,id'],
            'image'       => ['required', 'image', 'mimes:png,jpg,jpeg,webp',],
            'title'       => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_url'  => ['nullable', 'url'],
            'order'       => ['nullable', 'integer', 'min:0'],
        ]);

        // Menyimpan gambar
        $data['image_path'] = $request->file('image')->store('home/slides', 'public');

        // Menyimpan data slide
        HomeSlide::create($data);
        return redirect()->route('admin.home-slides.index')->with('ok', 'Slide dibuat.');
    }

    // Menampilkan form untuk mengedit Slide
    public function edit(HomeSlide $home_slide)
    {
        // Ambil data HomeLandingPage untuk dropdown
        $homes = HomeLandingPage::pluck('title', 'id');
        return view('admin.home_slide.edit', ['slide' => $home_slide, 'homes' => $homes]);
    }

    // Mengupdate data Slide
    public function update(Request $request, HomeSlide $home_slide)
    {
        // Validasi data
        $data = $request->validate([
            'home_id'     => ['required', 'exists:home_landing_pages,id'],
            'image'       => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'title'       => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_url'  => ['nullable', 'url'],
            'order'       => ['nullable', 'integer', 'min:0'],
        ]);

        // Cek jika ada gambar baru dan hapus gambar lama
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($home_slide->image_path);
            $data['image_path'] = $request->file('image')->store('home/slides', 'public');
        }

        // Update data slide
        $home_slide->update($data);
        return back()->with('ok', 'Slide diupdate.');
    }

    // Menghapus Slide
    public function destroy(HomeSlide $home_slide)
    {
        // Hapus gambar dari storage dan data slide
        Storage::disk('public')->delete($home_slide->image_path);
        $home_slide->delete();
        return back()->with('ok', 'Slide dihapus.');
    }
}
