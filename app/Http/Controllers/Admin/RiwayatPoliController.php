<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;

class RiwayatPoliController extends Controller
{
    public function index()
    {
        $riwayatPolis = DaftarPoli::with(['pasien', 'jadwalPeriksa.dokter', 'periksas'])
            ->latest()
            ->get();

        return view('admin.riwayat-poli.index', compact('riwayatPolis'));
    }

    public function show(string $id)
    {
        $riwayat = DaftarPoli::with([
            'pasien',
            'jadwalPeriksa.dokter',
            'periksas.detailPeriksas.obat',
        ])->findOrFail($id);

        return view('admin.riwayat-poli.show', compact('riwayat'));
    }
}