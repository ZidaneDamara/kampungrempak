<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VillageOfficial extends Model
{
    use HasFactory;

    protected $fillable = [
        'jabatan',
        'nama',
        'nip',
        'jenis_kelamin',
        'pendidikan',
        'tanggal_mulai_jabatan',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_mulai_jabatan' => 'date'
    ];
}
