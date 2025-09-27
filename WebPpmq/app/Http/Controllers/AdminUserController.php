<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class AdminUserController extends Controller
{
    // LIST
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q',''));
        $users = User::query()
            ->when($q, function ($qr) use ($q) {
                $qr->where(function ($x) use ($q) {
                    $x->where('name','like',"%{$q}%")
                      ->orWhere('email','like',"%{$q}%")
                      ->orWhere('username','like',"%{$q}%")
                      ->orWhere('phone','like',"%{$q}%");
                });
            })
            ->select(
                'id','name','email','username','phone','role',
                'profile_photo','publisher_slug','created_at',
                'website_url','instagram_url','location',
            )
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users','q'));
    }

    // FORM CREATE
    public function create()
    {
        return view('admin.users.create');
    }

    // SIMPAN BARU
    public function store(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'name'          => ['required','string','max:100'],
            'username'      => ['nullable','string','max:50','unique:users,username'],
            'email'         => ['required','email','max:150','unique:users,email'],
            'phone'         => ['nullable','string','max:30'],
            'role'          => ['required', Rule::in(['admin','user'])],
            'password'      => ['required','string','min:6','max:100'],
            'profile_photo' => ['nullable','image','max:2048'],
            'website_url'   => ['nullable','string','max:255'],
            'instagram_url' => ['nullable','string','max:255'],
            'location'      => ['nullable','string','max:100'],
        ]);

        // Upload foto (kalau ada)
        if ($request->hasFile('profile_photo')) {
            $validated['profile_photo'] = $request->file('profile_photo')->store('profile-photos','public');
        }

        // Buat slug unik untuk publisher
        $seed = $validated['name'] ?: strtok($validated['email'],'@');
        $validated['publisher_slug'] = User::uniquePublisherSlug($seed);

        // Hash password
        $validated['password'] = bcrypt($validated['password']);

        // Create User (URL akan dinormalisasi oleh mutator di Model)
        User::create($validated);

        return redirect()->route('admin.users.index')->with('ok','User berhasil ditambahkan.');
    }

    // FORM EDIT
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // UPDATE
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'          => ['required','string','max:100'],
            'username'      => ['nullable','string','max:50', Rule::unique('users','username')->ignore($user->id)],
            'email'         => ['required','email','max:150', Rule::unique('users','email')->ignore($user->id)],
            'phone'         => ['nullable','string','max:30'],
            'role'          => ['required', Rule::in(['admin','user'])],
            'password'      => ['nullable','string','min:6','max:100'],
            'profile_photo' => ['nullable','image','max:2048'],
            'website_url'   => ['nullable','string','max:255'],
            'instagram_url' => ['nullable','string','max:255'],
            'location'      => ['nullable','string','max:100'],
        ]);

        // Update foto profil jika ada
        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            // simpan path baru ke $validated agar ikut ter-update
            $validated['profile_photo'] = $request->file('profile_photo')->store('profile-photos','public');
        }

        // Password: hanya update jika diisi
        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        // Update data user (URL dinormalisasi di Model)
        $user->update($validated);

        return redirect()->route('admin.users.index')->with('ok','User berhasil diupdate.');
    }

    // HAPUS
    public function destroy(User $user)
    {
        // Hapus foto profil jika ada
        if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        // Hapus user
        $user->delete();

        return redirect()->route('admin.users.index')->with('ok','User berhasil dihapus.');
    }
}
