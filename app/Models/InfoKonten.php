<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfoKonten extends Model
{
    protected $table = 'info_kontens';

    protected $fillable = [
        'tipe',
        'judul',
        'subjudul',
        'deskripsi',
    ];
}
