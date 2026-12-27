<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalPeriksa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JadwalPeriksaController extends Controller
{
    public function index()
    {
        $jadwals = JadwalPeriksa::with('dokter')->latest()->get();

        return view('admin.jadwal-periksa-admin.index', compact('jadwals'));
    }

    public function create()
    {
        $dokters = User::where('role', 'dokter')->orderBy('nama')->get();

        return view('admin.jadwal-periksa-admin.create', compact('dokters'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_dokter' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'dokter')),
            ],
            'hari' => 'required|string',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'status' => 'nullable|in:Aktif,Tidak Aktif',
        ]);

        $validated['status'] = $validated['status'] ?? 'Aktif';

        JadwalPeriksa::create($validated);

        return redirect()->route('admin.jadwal-periksa.index')
            ->with('success', 'Jadwal periksa berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $jadwal = JadwalPeriksa::findOrFail($id);
        $dokters = User::where('role', 'dokter')->orderBy('nama')->get();

        return view('admin.jadwal-periksa-admin.edit', compact('jadwal', 'dokters'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'id_dokter' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'dokter')),
            ],
            'hari' => 'required|string',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'status' => 'required|in:Aktif,Tidak Aktif',
        ]);

        $jadwal = JadwalPeriksa::findOrFail($id);
        $jadwal->update($validated);

        return redirect()->route('admin.jadwal-periksa.index')
            ->with('success', 'Jadwal periksa berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $jadwal = JadwalPeriksa::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('admin.jadwal-periksa.index')
            ->with('success', 'Jadwal periksa berhasil dihapus!');
    }
}