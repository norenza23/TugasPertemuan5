<x-layouts.app title="Data Dokter">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Data Dokter
        </h2>

        <div class="flex items-center gap-3">
            <button type="button" onclick="openExportModal()"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#272b7a] hover:bg-[#1f2263]
                       text-white rounded-xl text-sm font-semibold shadow-sm transition cursor-pointer">
                <i class="fas fa-download text-xs"></i>
                Eksport to ...
            </button>

            <a href="{{ route('dokter.create') }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#272b7a] hover:bg-[#1f2263]
                       text-white rounded-xl text-sm font-semibold shadow-sm transition">
                <i class="fas fa-plus text-xs"></i>
                Tambah Dokter
            </a>
        </div>
    </div>

    {{-- Card Table --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border">
        <div class="card-body p-0">

            <div class="overflow-x-auto">
                <table class="table w-full">

                    {{-- Table Head --}}
                    <thead class="bg-slate-100 text-slate-600 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Nama Dokter</th>
                            <th class="px-6 py-4">Email</th>
                            <th class="px-6 py-4">No. KTP</th>
                            <th class="px-6 py-4">No. HP</th>
                            <th class="px-6 py-4">Alamat</th>
                            <th class="px-6 py-4">Poli</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    {{-- Table Body --}}
                    <tbody class="text-sm text-slate-700">

                        @forelse($dokters as $dokter)
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $dokter->nama }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $dokter->email }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $dokter->no_ktp ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $dokter->no_hp ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $dokter->alamat ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                    {{ $dokter->poli->nama_poli ?? 'Belum Dipilih' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">

                                    {{-- Edit --}}
                                    <a href="{{ route('dokter.edit', $dokter->id) }}"
                                        class="inline-flex items-center gap-1 px-3 py-2 bg-amber-500 hover:bg-amber-600
                                               text-white rounded-lg text-xs font-semibold transition">
                                        <i class="fas fa-pen-to-square text-xs"></i>
                                        Edit
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('dokter.destroy', $dokter->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus dokter ini?')"
                                            class="inline-flex items-center gap-1 px-3 py-2 bg-red-500 hover:bg-red-600
                                                   text-white rounded-lg text-xs font-semibold transition cursor-pointer">
                                            <i class="fas fa-trash text-xs"></i>
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-16 text-slate-400">
                                <i class="fas fa-inbox text-3xl mb-3 block"></i>
                                Belum ada data dokter
                            </td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

    {{-- Popup Export Data Dokter --}}
    <div id="exportModal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="exportModalTitle"
        onclick="handleExportBackdropClick(event)"
        class="hidden fixed inset-0 z-50 items-center justify-center bg-slate-900/45 backdrop-blur-[2px] px-4">

        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[540px] border border-slate-200/80 overflow-hidden">

            {{-- Header --}}
            <div class="flex items-start justify-between px-7 pt-7 pb-5">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 border border-indigo-100 text-[#272b7a] flex items-center justify-center shrink-0">
                        <i class="fas fa-download text-base"></i>
                    </div>
                    <div>
                        <h3 id="exportModalTitle" class="text-lg font-bold text-slate-900 leading-snug">
                            Export Data Dokter
                        </h3>
                        <p class="text-sm text-slate-500 mt-0.5">
                            Pilih format dokumen yang ingin diunduh.
                        </p>
                    </div>
                </div>

                <button type="button" onclick="closeExportModal()" aria-label="Tutup popup"
                    class="w-9 h-9 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100
                           flex items-center justify-center transition cursor-pointer">
                    <i class="fas fa-xmark text-base"></i>
                </button>
            </div>

            {{-- Pilihan Format --}}
            <div class="px-7 pb-6 space-y-3.5" role="radiogroup" aria-label="Format dokumen export">
                {{-- Excel --}}
                <button type="button" id="option-excel" onclick="selectExportFormat('excel')"
                    class="w-full text-left flex items-center justify-between gap-4 p-4 rounded-2xl border-2 border-[#272b7a] bg-white transition cursor-pointer">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center shrink-0">
                            <i class="fas fa-table-cells text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-[15px] font-bold text-slate-900">Spreadsheet (Excel)</span>
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    .XLSX
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">
                                Cocok untuk olah data, filter kolom, dan rekapitulasi.
                            </p>
                        </div>
                    </div>

                    <span id="radio-excel"
                        class="w-6 h-6 rounded-full bg-[#272b7a] text-white flex items-center justify-center shrink-0 transition">
                        <i class="fas fa-check text-[11px]"></i>
                    </span>
                </button>

                {{-- PDF --}}
                <button type="button" id="option-pdf" onclick="selectExportFormat('pdf')"
                    class="w-full text-left flex items-center justify-between gap-4 p-4 rounded-2xl border border-slate-200 bg-white hover:border-slate-300 transition cursor-pointer">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-12 h-12 rounded-xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center shrink-0">
                            <i class="fas fa-file-lines text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-[15px] font-bold text-slate-900">Dokumen Cetak (PDF)</span>
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-rose-50 text-rose-600 border border-rose-200">
                                    .PDF
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">
                                Tata letak rapi siap cetak dan arsip resmi poliklinik.
                            </p>
                        </div>
                    </div>

                    <span id="radio-pdf"
                        class="w-6 h-6 rounded-full border-2 border-slate-300 bg-white flex items-center justify-center shrink-0 transition">
                    </span>
                </button>
            </div>

            {{-- Footer --}}
            <div class="px-7 py-4 bg-slate-50/70 border-t border-slate-100 flex items-center justify-end gap-3">
                <button type="button" onclick="closeExportModal()"
                    class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50
                           text-slate-700 text-sm font-semibold transition cursor-pointer">
                    Batal
                </button>

                <a id="exportDownloadLink" href="{{ route('admin.dokter.export') }}" onclick="closeExportModal()"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#272b7a] hover:bg-[#1f2263]
                           text-white text-sm font-semibold shadow-sm transition">
                    <i class="fas fa-download text-xs"></i>
                    <span id="exportDownloadLabel">Unduh Excel (.xlsx)</span>
                </a>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const exportOptions = {
            excel: {
                url: @json(route('admin.dokter.export')),
                label: 'Unduh Excel (.xlsx)'
            },
            pdf: {
                url: @json(route('admin.dokter.export.pdf')),
                label: 'Unduh PDF (.pdf)'
            }
        };

        function selectExportFormat(format) {
            const excelCard = document.getElementById('option-excel');
            const pdfCard = document.getElementById('option-pdf');
            const excelRadio = document.getElementById('radio-excel');
            const pdfRadio = document.getElementById('radio-pdf');
            const downloadLink = document.getElementById('exportDownloadLink');
            const downloadLabel = document.getElementById('exportDownloadLabel');

            const isExcel = format === 'excel';

            excelCard.className = isExcel
                ? 'w-full text-left flex items-center justify-between gap-4 p-4 rounded-2xl border-2 border-[#272b7a] bg-white transition cursor-pointer'
                : 'w-full text-left flex items-center justify-between gap-4 p-4 rounded-2xl border border-slate-200 bg-white hover:border-slate-300 transition cursor-pointer';

            pdfCard.className = !isExcel
                ? 'w-full text-left flex items-center justify-between gap-4 p-4 rounded-2xl border-2 border-[#272b7a] bg-white transition cursor-pointer'
                : 'w-full text-left flex items-center justify-between gap-4 p-4 rounded-2xl border border-slate-200 bg-white hover:border-slate-300 transition cursor-pointer';

            excelRadio.className = isExcel
                ? 'w-6 h-6 rounded-full bg-[#272b7a] text-white flex items-center justify-center shrink-0 transition'
                : 'w-6 h-6 rounded-full border-2 border-slate-300 bg-white flex items-center justify-center shrink-0 transition';
            excelRadio.innerHTML = isExcel ? '<i class="fas fa-check text-[11px]"></i>' : '';

            pdfRadio.className = !isExcel
                ? 'w-6 h-6 rounded-full bg-[#272b7a] text-white flex items-center justify-center shrink-0 transition'
                : 'w-6 h-6 rounded-full border-2 border-slate-300 bg-white flex items-center justify-center shrink-0 transition';
            pdfRadio.innerHTML = !isExcel ? '<i class="fas fa-check text-[11px]"></i>' : '';

            const selected = exportOptions[format] || exportOptions.excel;
            downloadLink.href = selected.url;
            downloadLabel.textContent = selected.label;
        }

        function openExportModal() {
            selectExportFormat('excel');
            const modal = document.getElementById('exportModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeExportModal() {
            const modal = document.getElementById('exportModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        function handleExportBackdropClick(event) {
            if (event.target.id === 'exportModal') {
                closeExportModal();
            }
        }

        document.addEventListener('keydown', function (event) {
            const modal = document.getElementById('exportModal');
            if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                closeExportModal();
            }
        });
    </script>
    @endpush

</x-layouts.app>