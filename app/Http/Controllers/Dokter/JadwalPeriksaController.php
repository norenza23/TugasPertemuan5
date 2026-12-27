<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\JadwalPeriksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalPeriksaController extends Controller
{
    public function index()
    {
        $jadwals = JadwalPeriksa::where('id_dokter', Auth::id())->get();

        return view('dokter.jadwal-periksa-dokter.index', compact('jadwals'));
    }

    public function create()
    {
        return view('dokter.jadwal-periksa-dokter.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'hari' => 'required|string',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ]);

        $validated['id_dokter'] = Auth::id();
        $validated['status'] = 'Aktif';

        JadwalPeriksa::create($validated);

        return redirect()->route('dokter.jadwal-periksa.index')
            ->with('success', 'Jadwal periksa berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $jadwal = JadwalPeriksa::where('id', $id)
            ->where('id_dokter', Auth::id())
            ->firstOrFail();

        return view('dokter.jadwal-periksa-dokter.edit', compact('jadwal'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'hari' => 'required|string',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $jadwal = JadwalPeriksa::where('id', $id)
            ->where('id_dokter', Auth::id())
            ->firstOrFail();

        $jadwal->update($validated);

        return redirect()->route('dokter.jadwal-periksa.index')
            ->with('success', 'Jadwal periksa berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $jadwal = JadwalPeriksa::where('id', $id)
            ->where('id_dokter', Auth::id())
            ->firstOrFail();

        $jadwal->delete();

        return redirect()->route('dokter.jadwal-periksa.index')
            ->with('success', 'Jadwal periksa berhasil dihapus!');
    }
}