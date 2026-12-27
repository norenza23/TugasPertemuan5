<x-layouts.app title="Detail Riwayat Pendaftaran Poli">

    @php
        $rawPeriksa = $periksa ?? ($riwayat->periksas ?? ($riwayat->periksa ?? null));
        $periksa = $rawPeriksa instanceof \Illuminate\Support\Collection
            ? $rawPeriksa->first()
            : $rawPeriksa;

        $detailObats = $periksa?->detailPeriksas ?? collect();
    @endphp

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.riwayat-poli.index') }}" class="inline-flex items-center justify-center w-9 h-9
                  rounded-lg bg-slate-100 text-slate-500
                  hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">
            Detail Riwayat Pendaftaran Poli
        </h2>
    </div>

    <div class="w-full flex flex-col gap-5">

        {{-- Catatan Dokter --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800">Catatan Dokter</h3>
                    @if($periksa?->tgl_periksa)
                        <span class="text-xs text-slate-400">
                            Diperiksa: {{ \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') }}
                        </span>
                    @endif
                </div>
                <div class="px-6 py-5 text-sm text-slate-600">
                    @if($periksa)
                        {{ $periksa->catatan ?: 'Tidak ada catatan dokter.' }}
                    @else
                        <span class="text-slate-400">Pasien belum diperiksa sehingga belum ada catatan dokter.</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Nama Obat --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Nama Obat</h3>
                </div>
                <div class="p-0">
                    @if($detailObats->count() > 0)
                        <table class="table table-zebra w-full">
                            <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="px-6 py-4">#</th>
                                    <th class="px-6 py-4">Nama Obat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($detailObats as $index => $detail)
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-6 py-4 text-slate-500 w-16">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 font-semibold text-slate-800">
                                            {{ $detail->obat?->nama_obat ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="px-6 py-5 text-sm text-slate-400">
                            Tidak ada obat yang diresepkan.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Total Biaya --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body px-6 py-5 flex items-center justify-between">
                <span class="font-bold text-slate-700">Total Biaya</span>
                <span class="text-2xl font-bold text-[#2d4499]">
                    Rp {{ number_format($periksa?->biaya_periksa ?? 0, 0, ',', '.') }}
                </span>
            </div>
        </div>

    </div>

</x-layouts.app>