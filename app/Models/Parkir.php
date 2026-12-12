<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parkir extends Model
{
    protected $table = 'parkir';
    protected $primaryKey = 'id_parkir';

    protected $fillable = [
        'gambar', 'nomor_plat', 'jenis_kendaraan',
        'nama_pemilik', 'jam_masuk', 'jam_keluar',
    ];

    protected $casts = [
        'jam_masuk'  => 'datetime',
        'jam_keluar' => 'datetime',
    ];
}