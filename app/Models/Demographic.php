<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demographic extends Model
{
    use HasFactory;

    protected $fillable = [
        'penduduk_laki_laki',
        'penduduk_perempuan',
        'jumlah_penduduk',
        'jumlah_kk',
        'penduduk_miskin',
        'jumlah_kk_miskin',
        'umr_kabupaten',
        'wni_laki_laki',
        'wni_perempuan',
        'wna_laki_laki',
        'wna_perempuan'
    ];

    protected $casts = [
        'umr_kabupaten' => 'decimal:2'
    ];
}
