<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfileLandingPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileLandingController extends Controller
{
    public function index()
    {
        $items = ProfileLandingPage::latest()->paginate(20);
        return view('admin.profile_landing.index', compact('items'));
    }

    public function create()
    {
        return view('admin.profile_landing.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'heading'     => ['nullable','string','max:255'],
            'description' => ['nullable','string'],
            'vision'      => ['nullable','string'],
            'mission'     => ['nullable','string'],
            'media_type'  => ['required','in:image,video'],
            'media'       => ['nullable','file','mimes:png,jpg,jpeg,webp,mp4','max:10240'],
        ]);

        if ($request->hasFile('media')) {
            $folder = $data['media_type'] === 'video' ? 'profile/video' : 'profile/image';
            $data['media_path'] = $request->file('media')->store($folder,'public');
        }

        ProfileLandingPage::create($data);
        return redirect()->route('admin.profile-landing.index')->with('ok','Profile landing dibuat.');
    }

    public function edit(ProfileLandingPage $profile_landing)
    {
        return view('admin.profile_landing.edit', ['item'=>$profile_landing]);
    }

    public function update(Request $request, ProfileLandingPage $profile_landing)
    {
        $data = $request->validate([
            'heading'     => ['nullable','string','max:255'],
            'description' => ['nullable','string'],
            'vision'      => ['nullable','string'],
            'mission'     => ['nullable','string'],
            'media_type'  => ['required','in:image,video'],
            'media'       => ['nullable','file','mimes:png,jpg,jpeg,webp,mp4','max:10240'],
        ]);

        if ($request->hasFile('media')) {
            if ($profile_landing->media_path) {
                Storage::disk('public')->delete($profile_landing->media_path);
            }
            $folder = $data['media_type'] === 'video' ? 'profile/video' : 'profile/image';
            $data['media_path'] = $request->file('media')->store($folder,'public');
        }

        $profile_landing->update($data);
        return back()->with('ok','Profile landing diupdate.');
    }

    public function destroy(ProfileLandingPage $profile_landing)
    {
        if ($profile_landing->media_path) {
            Storage::disk('public')->delete($profile_landing->media_path);
        }
        $profile_landing->delete();
        return back()->with('ok','Profile landing dihapus.');
    }
}
