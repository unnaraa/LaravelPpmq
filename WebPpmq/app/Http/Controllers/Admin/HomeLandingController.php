<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeLandingPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeLandingController extends Controller
{
//     public function index()
// {
//     // Ambil data dengan paginasi
//     $items = HomeLandingPage::latest()->paginate(20);
    
//     // Pastikan data diteruskan ke view
//     dd($items);  // Cek apakah data ada
//     return view('admin.home_landing.index', compact('items'));
// }

public function index()
{
    // Ambil data dengan paginasi
    $items = HomeLandingPage::latest()->paginate(20);  // Pastikan menggunakan paginate, bukan get()

    // Pastikan data diteruskan ke view
    return view('admin.home_landing.index', compact('items'));
}



    public function create()
    {
        return view('admin.home_landing.create');
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'title'       => ['nullable','string','max:255'],
        'description' => ['nullable','string'],
        'logo'        => ['nullable','image','mimes:png,jpg,jpeg,webp','max:2048'],
    ]);

    // Handle file upload for logo
    if ($request->hasFile('logo')) {
        $data['logo_path'] = $request->file('logo')->store('home/logo', 'public');
    }

    HomeLandingPage::create($data);
    return redirect()->route('admin.home-landing.index')->with('ok','Home landing dibuat.');
}


   public function edit(HomeLandingPage $home_landing)
{
    return view('admin.home_landing.edit', ['item'=>$home_landing]);
}

public function update(Request $request, HomeLandingPage $home_landing)
{
    $data = $request->validate([
        'title'       => ['nullable','string','max:255'],
        'description' => ['nullable','string'],
        'logo'        => ['nullable','image','mimes:png,jpg,jpeg,webp','max:2048'],
    ]);

    if ($request->hasFile('logo')) {
        if ($home_landing->logo_path) {
            Storage::disk('public')->delete($home_landing->logo_path);
        }
        $data['logo_path'] = $request->file('logo')->store('home/logo', 'public');
    }

    $home_landing->update($data);
    return back()->with('ok','Home landing diupdate.');
}


   public function destroy(HomeLandingPage $home_landing)
{
    if ($home_landing->logo_path) {
        Storage::disk('public')->delete($home_landing->logo_path);
    }
    $home_landing->delete();
    return back()->with('ok','Home landing dihapus.');
}

}
