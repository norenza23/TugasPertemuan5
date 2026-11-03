<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaftarPoli extends Model
{
    // Tentukan nama tabel secara eksplisit (opsional tapi disarankan, sesuaikan jika berbeda)
    protected $table = 'daftar_poli';
    
    // Nonaktifkan proteksi mass assignment untuk kemudahan, atau gunakan $fillable
    protected $guarded = ['id'];

    /**
     * Relasi ke JadwalPeriksa
     */
    public function jadwalPeriksa()
    {
        // 'id_jadwal' adalah nama kolom foreign key di tabel daftar_poli yang merujuk ke tabel jadwal_periksa
        return $this->belongsTo(JadwalPeriksa::class, 'id_jadwal');
    }

    /**
     * Relasi ke Pasien (dibutuhkan di line 17 pada controller Anda)
     */
    public function pasien()
    {
        // 'id_pasien' adalah nama kolom foreign key di tabel daftar_poli yang merujuk ke tabel pasien
        return $this->belongsTo(Pasien::class, 'id_pasien');
    }
}