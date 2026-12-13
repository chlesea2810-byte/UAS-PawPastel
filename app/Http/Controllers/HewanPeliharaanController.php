<?php

namespace App\Http\Controllers;

use App\Models\HewanPeliharaan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HewanPeliharaanController extends Controller
{
    // Publik: Halaman Home
    public function home()
    {
        $hewans = HewanPeliharaan::latest()->take(6)->get();
        return view('page.home', compact('hewans'));
    }

    // Publik: Daftar Hewan
    public function katalog()
    {
        $hewans = HewanPeliharaan::latest()->get();
        return view('page.hewan', compact('hewans'));
    }

    // Publik: Detail Hewan
    public function detail(HewanPeliharaan $hewan)
    {
        return view('page.hewan-detail', compact('hewan'));
    }

    // Publik: About
    public function about()
    {
        return view('page.about');
    }

    // Publik: Dashboard Ringkasan (di folder page)
    public function publicDashboard()
    {
        $totalHewan = HewanPeliharaan::count();
        $totalJenis = HewanPeliharaan::distinct('jenis')->count('jenis');
        $hewans = HewanPeliharaan::latest()->get();
        return view('page.dashboard', compact('totalHewan', 'totalJenis', 'hewans'));
    }

    // Publik: Halaman Profile
    public function profile()
    {
        $totalHewan = HewanPeliharaan::count();
        return view('page.profile', compact('totalHewan'));
    }

    // Admin: Ringkasan Home Admin
    public function adminHome()
    {
        $totalHewan = HewanPeliharaan::count();
        return view('admin.home', compact('totalHewan'));
    }

    // Admin: CRUD Index
    public function index()
    {
        $hewans = HewanPeliharaan::latest()->get();
        return view('admin.hewan.index', compact('hewans'));
    }

    public function create()
    {
        return view('admin.hewan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_hewan'    => 'required|string|max:20|unique:hewan_peliharaans,id_hewan',
            'gambar'      => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'nama_hewan'  => 'required|string|max:100',
            'jenis'       => 'required|string|max:50',
            'usia'        => 'required|string|max:50',
            'pemilik'     => 'required|string|max:100',
            'ras_spesies' => 'required|string|max:100',
        ], [
            'required'        => 'Kolom :attribute wajib diisi.',
            'id_hewan.unique' => 'ID Hewan sudah digunakan.',
            'gambar.required' => 'Gambar hewan wajib diunggah.',
            'gambar.image'    => 'File harus berupa gambar.',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);
            $validated['gambar'] = $namaFile;
        }

        HewanPeliharaan::create($validated);

        return redirect()->route('hewan.index')->with('success', 'Data hewan peliharaan berhasil ditambahkan.');
    }

    public function show(HewanPeliharaan $hewan)
    {
        return view('page.hewan-detail', compact('hewan'));
    }

    public function edit(HewanPeliharaan $hewan)
    {
        return view('admin.hewan.edit', compact('hewan'));
    }

    public function update(Request $request, HewanPeliharaan $hewan)
    {
        $validated = $request->validate([
            'id_hewan'    => 'required|string|max:20|unique:hewan_peliharaans,id_hewan,' . $hewan->id,
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'nama_hewan'  => 'required|string|max:100',
            'jenis'       => 'required|string|max:50',
            'usia'        => 'required|string|max:50',
            'pemilik'     => 'required|string|max:100',
            'ras_spesies' => 'required|string|max:100',
        ], [
            'required'        => 'Kolom :attribute wajib diisi.',
            'id_hewan.unique' => 'ID Hewan sudah digunakan.',
            'gambar.image'    => 'File harus berupa gambar.',
        ]);

        if ($request->hasFile('gambar')) {
            if ($hewan->gambar && file_exists(public_path('images/' . basename($hewan->gambar)))) {
                unlink(public_path('images/' . basename($hewan->gambar)));
            }
            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);
            $validated['gambar'] = $namaFile;
        }

        $hewan->update($validated);

        return redirect()->route('hewan.index')->with('success', 'Data hewan peliharaan berhasil diperbarui.');
    }

    public function destroy(HewanPeliharaan $hewan)
    {
        if ($hewan->gambar && file_exists(public_path('images/' . basename($hewan->gambar)))) {
            unlink(public_path('images/' . basename($hewan->gambar)));
        }

        $hewan->delete();

        return redirect()->route('hewan.index')->with('success', 'Data hewan peliharaan berhasil dihapus.');
    }

    public function exportPdf()
    {
        $hewans = HewanPeliharaan::orderBy('id_hewan')->get();
        $pdf = Pdf::loadView('admin.hewan.pdf', compact('hewans'))->setPaper('a4', 'landscape');
        return $pdf->stream('Laporan_Data_PawPastel.pdf');
    }
}