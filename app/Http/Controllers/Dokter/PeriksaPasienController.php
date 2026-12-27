<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        $obats = Obat::all();
        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_daftar_poli' => 'required',
            'obat_json' => 'required',
            'catatan' => 'nullable|string',
            'biaya_periksa' => 'required|integer',
        ]);

        $itemsObat = json_decode($request->obat_json, true);

        if (!is_array($itemsObat) || count($itemsObat) === 0) {
            return back()
                ->withErrors(['obat' => 'Pilih minimal satu obat terlebih dahulu.'])
                ->withInput();
        }

        try {
            DB::transaction(function () use ($request, $itemsObat) {
                $totalBiayaObat = 0;
                $obatDiproses = [];

                foreach ($itemsObat as $item) {
                    // Mendukung format array of IDs [1, 2] maupun array of objects [['id' => 1, 'jumlah' => 1]]
                    $obatId = is_array($item) ? ($item['id'] ?? null) : $item;
                    $jumlah = is_array($item) ? max(1, (int) ($item['jumlah'] ?? 1)) : 1;

                    $obat = Obat::lockForUpdate()->findOrFail($obatId);

                    if ($obat->stok <= 0 || $obat->stok < $jumlah) {
                        throw ValidationException::withMessages([
                            'obat' => "Stok obat {$obat->nama_obat} habis!",
                        ]);
                    }

                    $obat->decrement('stok', $jumlah);
                    $totalBiayaObat += ($obat->harga * $jumlah);

                    $obatDiproses[] = [
                        'id_obat' => $obat->id,
                        'jumlah' => $jumlah,
                    ];
                }

                $biayaPeriksa = ($totalBiayaObat > 0 ? $totalBiayaObat : (int) $request->biaya_periksa) + 150000;

                $periksa = Periksa::create([
                    'id_daftar_poli' => $request->id_daftar_poli,
                    'tgl_periksa' => now(),
                    'catatan' => $request->catatan,
                    'biaya_periksa' => $biayaPeriksa,
                ]);

                foreach ($obatDiproses as $detail) {
                    DetailPeriksa::create([
                        'id_periksa' => $periksa->id,
                        'id_obat' => $detail['id_obat'],
                    ]);
                }
            });
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Data periksa berhasil disimpan.');
    }
}