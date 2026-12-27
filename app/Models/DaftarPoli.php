<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\JadwalPeriksa;
use App\Models\Periksa;

class DaftarPoli extends Model
{
    // Tentukan nama tabel secara eksplisit
    protected $table = 'daftar_poli';
    
    // Nonaktifkan proteksi mass assignment
    protected $guarded = ['id'];

    /**
     * Relasi ke JadwalPeriksa
     */
    public function jadwalPeriksa()
    {
        // 'id_jadwal' adalah foreign key di tabel daftar_poli
        return $this->belongsTo(JadwalPeriksa::class, 'id_jadwal');
    }

    /**
     * Relasi ke Pasien (menggunakan model User karena data pasien ada di tabel users)
     */
    public function pasien()
    {
        // 'id_pasien' adalah foreign key di tabel daftar_poli
        return $this->belongsTo(User::class, 'id_pasien');
    }

    /**
     * Relasi ke data Periksa (dibutuhkan oleh PeriksaPasienController)
     */
    public function periksas()
    {
        // 'id_daftar_poli' adalah foreign key di tabel periksa yang merujuk ke id daftar_poli ini.
        // Gunakan hasOne jika 1 pendaftaran hanya menghasilkan 1 data pemeriksaan.
        return $this->hasOne(Periksa::class, 'id_daftar_poli');
    }
}