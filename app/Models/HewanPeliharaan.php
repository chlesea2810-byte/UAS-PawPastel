<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HewanPeliharaan extends Model
{
    protected $table = 'hewan_peliharaans';

    protected $fillable = [
        'id_hewan',
        'gambar',
        'nama_hewan',
        'jenis',
        'usia',
        'pemilik',
        'ras_spesies',
    ];
}