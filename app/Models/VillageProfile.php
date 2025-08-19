<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillageProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'kelurahan',
        'dasar_hukum_pembentukan',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'luas_wilayah',
        'batas_utara',
        'batas_selatan',
        'batas_timur',
        'batas_barat',
        'jarak_kecamatan',
        'jarak_kabupaten',
        'jarak_provinsi',
        'jarak_negara',
        'ketinggian_tanah',
        'curah_hujan',
        'topografi',
        'suhu_rata_rata'
    ];

    protected $casts = [
        'luas_wilayah' => 'decimal:2',
        'ketinggian_tanah' => 'decimal:2',
        'curah_hujan' => 'decimal:2',
        'suhu_rata_rata' => 'decimal:2'
    ];
}
