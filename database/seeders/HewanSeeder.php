<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\HewanPeliharaan;

class HewanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'id_hewan' => 'HWN-001',
                'gambar' => 'images/scottish-foid.jpg',
                'nama_hewan' => 'Mochi',
                'jenis' => 'Kucing',
                'usia' => '1 Tahun',
                'pemilik' => 'Abdul Rafi',
                'ras_spesies' => 'Scottish Fold',
            ],
            [
                'id_hewan' => 'HWN-002',
                'gambar' => 'images/golden-retriever.jpg',
                'nama_hewan' => 'Bruno',
                'jenis' => 'Anjing',
                'usia' => '2 Tahun',
                'pemilik' => 'Ahmad Syaefudin',
                'ras_spesies' => 'Golden Retriever',
            ],
            [
                'id_hewan' => 'HWN-003',
                'gambar' => 'images/Holland-Lop.jpg',
                'nama_hewan' => 'Snowy',
                'jenis' => 'Kelinci',
                'usia' => '8 Bulan',
                'pemilik' => 'Nazwa arneta',
                'ras_spesies' => 'Holland Lop',
            ],
            [
                'id_hewan' => 'HWN-004',
                'gambar' => 'images/Syrian-Hamster.jpg',
                'nama_hewan' => 'Koko',
                'jenis' => 'Hamster',
                'usia' => '5 Bulan',
                'pemilik' => 'Azkia Salsabila',
                'ras_spesies' => 'Syrian Hamster',
            ],
            [
                'id_hewan' => 'HWN-005',
                'gambar' => 'images/British-Shorthair.jpg',
                'nama_hewan' => 'Luna',
                'jenis' => 'Kucing',
                'usia' => '1 Tahun 4 Bulan',
                'pemilik' => 'Muhamad Rafly',
                'ras_spesies' => 'British Shorthair',
            ],
            [
                'id_hewan' => 'HWN-006',
                'gambar' => 'images/poodle.jpg',
                'nama_hewan' => 'Choco',
                'jenis' => 'Anjing',
                'usia' => '3 Tahun',
                'pemilik' => 'Brian Akbar',
                'ras_spesies' => 'Poodle',
            ],
            [
                'id_hewan' => 'HWN-007',
                'gambar' => 'images/Lovebird.jpg',
                'nama_hewan' => 'Pipi',
                'jenis' => 'Burung',
                'usia' => '10 Bulan',
                'pemilik' => 'Lutcia nur',
                'ras_spesies' => 'Lovebird',
            ],
            [
                'id_hewan' => 'HWN-008',
                'gambar' => 'images/Munchkin.jpg',
                'nama_hewan' => 'Boba',
                'jenis' => 'Kucing',
                'usia' => '6 Bulan',
                'pemilik' => 'Nur Rohman',
                'ras_spesies' => 'Munchkin',
            ],
            [
                'id_hewan' => 'HWN-009',
                'gambar' => 'images/corgi.jpg',
                'nama_hewan' => 'Max',
                'jenis' => 'Anjing',
                'usia' => '1 Tahun 8 Bulan',
                'pemilik' => 'Marcella Audiya',
                'ras_spesies' => 'Corgi',
            ],
            [
                'id_hewan' => 'HWN-010',
                'gambar' => 'images/Mini-Rex.jpg',
                'nama_hewan' => 'Poppy',
                'jenis' => 'Kelinci',
                'usia' => '1 Tahun',
                'pemilik' => 'Wahyudin',
                'ras_spesies' => 'Mini Rex',
            ],
            [
                'id_hewan' => 'HWN-011',
                'gambar' => 'images/winter-white.jpeg',
                'nama_hewan' => 'Peanut',
                'jenis' => 'Hamster',
                'usia' => '4 Bulan',
                'pemilik' => 'Raffa Fauzan',
                'ras_spesies' => 'Winter White',
            ],
            [
                'id_hewan' => 'HWN-012',
                'gambar' => 'images/Ragdoll.jpg',
                'nama_hewan' => 'Milo',
                'jenis' => 'Kucing',
                'usia' => '2 Tahun',
                'pemilik' => 'Muhamad Rizky',
                'ras_spesies' => 'Ragdoll',
            ],
            [
                'id_hewan' => 'HWN-013',
                'gambar' => 'images/beagle.jpg',
                'nama_hewan' => 'Rocky',
                'jenis' => 'Anjing',
                'usia' => '2 Tahun 6 Bulan',
                'pemilik' => 'Damar Dwi',
                'ras_spesies' => 'Beagle',
            ],
            [
                'id_hewan' => 'HWN-014',
                'gambar' => 'images/parkit-australia.jpg',
                'nama_hewan' => 'Kiwi',
                'jenis' => 'Burung',
                'usia' => '1 Tahun 2 Bulan',
                'pemilik' => 'Dafa Abiyu',
                'ras_spesies' => 'Parkit Australia',
            ],
            [
                'id_hewan' => 'HWN-015',
                'gambar' => 'images/domestic.jpg',
                'nama_hewan' => 'Oreo',
                'jenis' => 'Kucing',
                'usia' => '9 Bulan',
                'pemilik' => 'Titi',
                'ras_spesies' => 'Domestik',
            ],
            [
                'id_hewan' => 'HWN-016',
                'gambar' => 'images/Pomeranian.jpg',
                'nama_hewan' => 'Bella',
                'jenis' => 'Anjing',
                'usia' => '1 Tahun 3 Bulan',
                'pemilik' => 'Laishalwa',
                'ras_spesies' => 'Pomeranian',
            ],
            [
                'id_hewan' => 'HWN-017',
                'gambar' => 'images/Lionhead.jpg',
                'nama_hewan' => 'Cotton',
                'jenis' => 'Kelinci',
                'usia' => '7 Bulan',
                'pemilik' => 'Virizky Putra',
                'ras_spesies' => 'Lionhead',
            ],
            [
                'id_hewan' => 'HWN-018',
                'gambar' => 'images/Roborovski.jpg',
                'nama_hewan' => 'Cookie',
                'jenis' => 'Hamster',
                'usia' => '6 Bulan',
                'pemilik' => 'Faiz Yusuf',
                'ras_spesies' => 'Roborovski',
            ],
            [
                'id_hewan' => 'HWN-019',
                'gambar' => 'images/Maine-Coon.jpg',
                'nama_hewan' => 'Simba',
                'jenis' => 'Kucing',
                'usia' => '2 Tahun 3 Bulan',
                'pemilik' => 'Fauzan Kaka',
                'ras_spesies' => 'Maine Coon',
            ],
            [
                'id_hewan' => 'HWN-020',
                'gambar' => 'images/Sulcata.jpg',
                'nama_hewan' => 'Tutu',
                'jenis' => 'Kura-kura',
                'usia' => '3 Tahun',
                'pemilik' => 'Fithran Fuadi',
                'ras_spesies' => 'Sulcata',
            ],
        ];

        foreach ($data as $item) {
            HewanPeliharaan::updateOrCreate(
                ['id_hewan' => $item['id_hewan']],
                $item
            );
        }
    }
}
