<?php

namespace Database\Seeders;

use App\Models\HewanPeliharaan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin',
                'password' => Hash::make('pawpat2026'),
            ]
        );

        $this ->call(HewanSeeder::class);

        $this->call(InfoKontenSeeder::class);

    }
}