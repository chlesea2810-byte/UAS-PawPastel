<?php

namespace Database\Seeders;

use App\Models\InfoKonten;
use Illuminate\Database\Seeder;

class InfoKontenSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'tipe'      => 'profile',
                'judul'     => 'Profil PawPastel (NIM 0)',
                'subjudul'  => 'Direktori & Manajemen Data Hewan Peliharaan',
                'deskripsi' => 'Menyimpan informasi identitas, jenis, usia, pemilik, serta ras/spesies hewan peliharaan secara terstruktur dan mudah diakses.',
            ],
            [
                'tipe'      => 'about',
                'judul'     => 'Tentang Aplikasi PawPastel',
                'subjudul'  => 'UAS Rekayasa Web — Sistem Informasi UNPAM',
                'deskripsi' => 'Aplikasi web berbasis Laravel dengan tampilan bertema warna pastel, halaman publik tanpa login, panel admin CRUD lengkap, DataTables, dan fitur Export PDF.',
            ],
        ];

        foreach ($items as $item) {
            InfoKonten::firstOrCreate(
                [
                    'tipe'  => $item['tipe'],
                    'judul' => $item['judul'],
                ],
                $item
            );
        }
    }
}