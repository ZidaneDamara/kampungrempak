<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandUse extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori',
        'jenis_penggunaan',
        'luas',
        'keterangan'
    ];

    protected $casts = [
        'luas' => 'decimal:2'
    ];
}
