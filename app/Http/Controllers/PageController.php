<?php

namespace App\Http\Controllers;

use App\Models\HewanPeliharaan;

class PageController extends Controller
{
    public function home()
    {
        $hewans = HewanPeliharaan::latest()->get();
        return view('page.home', compact('hewans'));
    }

    public function hewan()
    {
        $hewans = HewanPeliharaan::latest()->get();
        return view('page.hewan', compact('hewans'));
    }

    public function hewanDetail(HewanPeliharaan $hewan)
    {
        return view('page.hewan-detail', compact('hewan'));
    }

    public function dashboard()
    {
        $totalHewan = HewanPeliharaan::count();
        $totalKucing = HewanPeliharaan::whereRaw('LOWER(jenis) = ?', ['kucing'])->count();
        $totalAnjing = HewanPeliharaan::whereRaw('LOWER(jenis) = ?', ['anjing'])->count();

        return view('page.dashboard', compact('totalHewan', 'totalKucing', 'totalAnjing'));
    }

    public function profile()
    {
        return view('page.profile');
    }

    public function about()
    {
        return view('page.about');
    }
}