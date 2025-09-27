<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user(); // user yang sedang login
        return view('profile.show', compact('user'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'          => ['required','string','max:100'],
            'username'      => ['nullable','string','max:50', Rule::unique('users','username')->ignore($user->id)],
            'email'         => ['required','email','max:150', Rule::unique('users','email')->ignore($user->id)],
            'phone'         => ['nullable','string','max:30'],
            'location'      => ['nullable','string','max:100'],      // "Tempat" (Solo, Jakarta, dst)
            'website_url'   => ['nullable','string','max:255'],
            'instagram_url' => ['nullable','string','max:255'],
            'profile_photo' => ['nullable','image','max:2048'],
            'password'      => ['nullable','string','min:6','max:100'],
        ]);

        // Foto profil (hapus lama jika ada)
        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            $validated['profile_photo'] = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        // Password hanya diupdate kalau diisi
        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Update user
        $user->update($validated);

        return back()->with('ok','Profil berhasil diperbarui.');
    }
}
