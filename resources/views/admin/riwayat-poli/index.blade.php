<x-layouts.app title="Riwayat Pendaftaran Poli">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Riwayat Pendaftaran Poli
        </h2>
    </div>

    {{-- Card --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
        <div class="card-body p-0">

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">

                    {{-- Head --}}
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Nama Poli</th>
                            <th class="px-6 py-4">Nama Dokter</th>
                            <th class="px-6 py-4">Tanggal Jadwal</th>
                            <th class="px-6 py-4">Nomor Antrian</th>
                            <th class="px-6 py-4">Status Pemeriksaan</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    {{-- Body --}}
                    <tbody>
                        @forelse($riwayatPolis as $riwayat)
                            @php
                                $dataPeriksa = $riwayat->periksas ?? $riwayat->periksa ?? null;

                                if ($dataPeriksa instanceof \Illuminate\Support\Collection) {
                                    $sudahDiperiksa = $dataPeriksa->isNotEmpty();
                                } elseif (is_object($dataPeriksa)) {
                                    $sudahDiperiksa = true;
                                } else {
                                    $sudahDiperiksa = !empty($dataPeriksa);
                                }

                                $tanggalJadwal = $riwayat->jadwalPeriksa?->tanggal
                                    ?? $riwayat->tanggal_daftar
                                    ?? $riwayat->created_at;
                            @endphp

                            <tr class="hover:bg-slate-50 transition">

                                {{-- Nama Poli --}}
                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $riwayat->jadwalPeriksa?->dokter?->poli?->nama_poli
                                        ?? $riwayat->jadwalPeriksa?->poli?->nama_poli
                                        ?? '-' }}
                                </td>

                                {{-- Nama Dokter --}}
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $riwayat->jadwalPeriksa?->dokter?->nama ?? '-' }}
                                </td>

                                {{-- Tanggal Jadwal --}}
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $tanggalJadwal ? \Carbon\Carbon::parse($tanggalJadwal)->format('d/m/Y') : '-' }}
                                    @if($riwayat->jadwalPeriksa?->hari)
                                        <span class="text-xs text-slate-400">({{ $riwayat->jadwalPeriksa->hari }})</span>
                                    @endif
                                </td>

                                {{-- Nomor Antrian --}}
                                <td class="px-6 py-4 font-semibold text-slate-700">
                                    {{ $riwayat->no_antrian ?? '-' }}
                                </td>

                                {{-- Status Pemeriksaan --}}
                                <td class="px-6 py-4">
                                    @if($sudahDiperiksa)
                                        <span class="badge badge-success badge-sm text-white font-medium">
                                            Sudah Diperiksa
                                        </span>
                                    @else
                                        <span class="badge badge-warning badge-sm text-slate-800 font-medium">
                                            Belum Diperiksa
                                        </span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.riwayat-poli.show', $riwayat->id) }}"
                                       class="btn btn-sm bg-blue-500 hover:bg-blue-600 text-white border-none rounded-lg px-4">
                                        <i class="fas fa-eye"></i>
                                        Detail
                                    </a>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-14 text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="fas fa-inbox text-3xl"></i>
                                        <span>Belum ada riwayat pendaftaran poli</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</x-layouts.app>