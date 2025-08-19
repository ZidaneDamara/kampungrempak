<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillageFinance extends Model
{
    use HasFactory;

    protected $fillable = [
        'tahun',
        'sisa_anggaran_tahun_lalu',
        'penerimaan_rutin',
        'pengeluaran_rutin',
        'penerimaan_pembangunan',
        'pengeluaran_pembangunan',
        'pendapatan_asli_desa',
        'bantuan_pusat',
        'bantuan_provinsi',
        'bantuan_kabupaten'
    ];

    protected $casts = [
        'sisa_anggaran_tahun_lalu' => 'decimal:2',
        'penerimaan_rutin' => 'decimal:2',
        'pengeluaran_rutin' => 'decimal:2',
        'penerimaan_pembangunan' => 'decimal:2',
        'pengeluaran_pembangunan' => 'decimal:2',
        'pendapatan_asli_desa' => 'decimal:2',
        'bantuan_pusat' => 'decimal:2',
        'bantuan_provinsi' => 'decimal:2',
        'bantuan_kabupaten' => 'decimal:2'
    ];
}
