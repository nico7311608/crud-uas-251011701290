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

    public function getGambarUrlAttribute(): ?string
    {
        if (!$this->gambar) {
            return null;
        }

        // Lokal: file di storage (lewat storage:link)
        if (file_exists(public_path('storage/' . $this->gambar))) {
            return asset('storage/' . $this->gambar);
        }

        // Online: salinan di public/img
        return asset('img/' . $this->gambar);
    }
}