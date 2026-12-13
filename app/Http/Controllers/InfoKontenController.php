<?php

namespace App\Http\Controllers;

use App\Models\HewanPeliharaan;
use App\Models\InfoKonten;
use Illuminate\Http\Request;

class InfoKontenController extends Controller
{
    // Publik: Halaman Profile
    public function publicProfile()
    {
        $profiles = InfoKonten::where('tipe', 'profile')->latest()->get();
        $totalHewan = HewanPeliharaan::count();
        return view('page.profile', compact('profiles', 'totalHewan'));
    }

    // Publik: Halaman About
    public function publicAbout()
    {
        $abouts = InfoKonten::where('tipe', 'about')->latest()->get();
        return view('page.about', compact('abouts'));
    }

    // Admin: Daftar Profile & About
    public function index()
    {
        $kontens = InfoKonten::latest()->get();
        return view('admin.konten.index', compact('kontens'));
    }

    // Admin: Form Tambah Profile / About
    public function create()
    {
        return view('admin.konten.create');
    }

    // Admin: Simpan Data Baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipe'      => 'required|in:profile,about',
            'judul'     => 'required|string|max:150',
            'subjudul'  => 'nullable|string|max:150',
            'deskripsi' => 'required|string',
        ], [
            'tipe.required'      => 'Tipe konten (Profile/About) wajib dipilih.',
            'judul.required'     => 'Judul wajib diisi.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
        ]);

        InfoKonten::create($validated);

        return redirect()->route('konten.index')->with('success', 'Konten berhasil ditambahkan.');
    }

    // Admin: Form Edit Profile / About
    public function edit(InfoKonten $konten)
    {
        return view('admin.konten.edit', compact('konten'));
    }

    // Admin: Update Data
    public function update(Request $request, InfoKonten $konten)
    {
        $validated = $request->validate([
            'tipe'      => 'required|in:profile,about',
            'judul'     => 'required|string|max:150',
            'subjudul'  => 'nullable|string|max:150',
            'deskripsi' => 'required|string',
        ], [
            'tipe.required'      => 'Tipe konten (Profile/About) wajib dipilih.',
            'judul.required'     => 'Judul wajib diisi.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
        ]);

        $konten->update($validated);

        return redirect()->route('konten.index')->with('success', 'Konten berhasil diperbarui.');
    }

    // Admin: Hapus Data
    public function destroy(InfoKonten $konten)
    {
        $konten->delete();

        return redirect()->route('konten.index')->with('success', 'Konten berhasil dihapus.');
    }
}