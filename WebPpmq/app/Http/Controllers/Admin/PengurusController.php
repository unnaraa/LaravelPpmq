<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengurus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengurusController extends Controller
{
    // Tampilkan daftar pengurus
    public function index(Request $request)
    {
        $tahun_jabatan = $request->query('tahun_jabatan', date('Y'));
        $pengurus = Pengurus::where('tahun_jabatan', (int)$tahun_jabatan)
            ->orderBy('nama', 'asc')
            ->paginate(10);

        return view('admin.pengurus.index', compact('pengurus', 'tahun_jabatan'));
    }

    // Form tambah pengurus
    public function create()
    {
        return view('admin.pengurus.create');
    }

    // Simpan pengurus baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'tahun_jabatan' => 'required|integer|digits:4|min:2000|max:2100',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $foto_path = $request->hasFile('foto') ? $request->file('foto')->store('photos', 'public') : null;

        Pengurus::create([
            'nama' => $validated['nama'],
            'jabatan' => $validated['jabatan'],
            'tahun_jabatan' => $validated['tahun_jabatan'],
            'deskripsi' => $validated['deskripsi'] ?? '',
            'foto' => $foto_path,
        ]);

        return redirect()->route('admin.pengurus.index')->with('ok', 'Pengurus berhasil ditambahkan!');
    }

    // Tampilkan detail pengurus
    public function show(Pengurus $pengurus)
    {
        return view('admin.pengurus.show', compact('pengurus'));
    }

    // Hapus pengurus
    public function destroy(Pengurus $pengurus)
    {
        if ($pengurus->foto && Storage::disk('public')->exists($pengurus->foto)) {
            Storage::disk('public')->delete($pengurus->foto);
        }

        $pengurus->delete();

        return redirect()->route('admin.pengurus.index')->with('ok', 'Pengurus berhasil dihapus.');
    }
}
