<x-layouts.app title="Edit Profil">

    @php
        $initial = mb_strtoupper(mb_substr(trim($user->nama ?? 'A'), 0, 1));

        $pesanErrorId = function (string $message, string $field = ''): string {
            $map = [
                'validation.confirmed' => 'Konfirmasi password baru tidak cocok.',
                'validation.required' => 'Field ini wajib diisi.',
                'validation.email' => 'Format email tidak valid.',
                'validation.unique' => 'Email sudah digunakan oleh akun lain.',
                'validation.current_password' => 'Password lama tidak sesuai.',
                'validation.min.string' => 'Password baru minimal 8 karakter.',
                'validation.max.string' => 'Isian melebihi batas maksimal karakter.',
            ];

            if (array_key_exists($message, $map)) {
                return $map[$message];
            }

            if ($field === 'password' && str_contains(strtolower($message), 'confirmation')) {
                return 'Konfirmasi password baru tidak cocok.';
            }

            return $message;
        };
    @endphp

    <div class="max-w-xl mx-auto">
        <div class="bg-white rounded-2xl shadow-lg border border-slate-200/90 overflow-hidden">

            {{-- Header --}}
            <div class="flex items-start justify-between gap-4 px-6 py-5 border-b border-slate-100">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-full bg-[#272b7a] text-white font-semibold text-base flex items-center justify-center shrink-0">
                        {{ $initial }}
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 leading-tight">
                            Edit Profil
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                            Kelola informasi akun &amp; kata sandi {{ $user->nama ?? 'admin' }}.
                        </p>
                    </div>
                </div>

                <a href="{{ url()->previous() }}" aria-label="Tutup"
                    class="w-9 h-9 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition shrink-0">
                    <i class="fas fa-xmark text-base"></i>
                </a>
            </div>

            {{-- Body Form --}}
            <form action="{{ route('profile.update') }}" method="POST" novalidate>
                @csrf
                @method('PATCH')

                <div class="px-6 py-5 space-y-5">

                    @if (session('success'))
                        <div class="flex items-center gap-2.5 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">
                            <i class="fas fa-circle-check"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="flex items-center gap-2.5 px-4 py-3 rounded-xl bg-rose-500 text-white text-sm font-medium">
                            <i class="fas fa-circle-exclamation"></i>
                            <span>Periksa kembali input form profil Anda.</span>
                        </div>
                    @endif

                    {{-- Informasi Akun --}}
                    <div class="space-y-4">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Informasi Akun
                        </p>

                        <div>
                            <label for="nama" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                Nama Lengkap
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                    <i class="far fa-user text-sm"></i>
                                </span>
                                <input id="nama" type="text" name="nama"
                                    value="{{ old('nama', $user->nama) }}"
                                    placeholder="Masukkan nama lengkap"
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#272b7a]/20 focus:border-[#272b7a] transition @error('nama') border-rose-500 bg-rose-50/30 @else border-slate-300 bg-white @enderror">
                            </div>
                            @error('nama')
                                <p class="text-rose-600 text-xs mt-1.5">{{ $pesanErrorId($message, 'nama') }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                Alamat Email
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                    <i class="far fa-envelope text-sm"></i>
                                </span>
                                <input id="email" type="email" name="email"
                                    value="{{ old('email', $user->email) }}"
                                    placeholder="Masukkan alamat email"
                                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#272b7a]/20 focus:border-[#272b7a] transition @error('email') border-rose-500 bg-rose-50/30 @else border-slate-300 bg-white @enderror">
                            </div>
                            @error('email')
                                <p class="text-rose-600 text-xs mt-1.5">{{ $pesanErrorId($message, 'email') }}</p>
                            @enderror
                        </div>
                    </div>

                    <hr class="border-slate-200/80">

                    {{-- Ubah Password --}}
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                Ubah Password
                            </p>
                            <span class="px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-600 text-xs font-medium">
                                Opsional
                            </span>
                        </div>

                        <div>
                            <label for="current_password" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                Password Lama
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                    <i class="fas fa-lock text-xs"></i>
                                </span>
                                <input id="current_password" type="password" name="current_password"
                                    placeholder="Masukkan password saat ini"
                                    class="w-full pl-10 pr-11 py-2.5 rounded-xl border text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#272b7a]/20 focus:border-[#272b7a] transition @error('current_password') border-rose-500 bg-rose-50/30 @else border-slate-300 bg-white @enderror">
                                <button type="button" onclick="togglePasswordVisibility('current_password', this)"
                                    aria-label="Tampilkan atau sembunyikan password lama"
                                    class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-slate-700 transition cursor-pointer">
                                    <i class="far fa-eye text-sm"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="text-rose-600 text-xs mt-1.5">{{ $pesanErrorId($message, 'current_password') }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label for="password" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                    Password Baru
                                </label>
                                <div class="relative">
                                    <input id="password" type="password" name="password"
                                        placeholder="Minimal 8 karakter"
                                        class="w-full pl-3.5 pr-11 py-2.5 rounded-xl border text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#272b7a]/20 focus:border-[#272b7a] transition @error('password') border-rose-500 bg-rose-50/30 @else border-slate-300 bg-white @enderror">
                                    <button type="button" onclick="togglePasswordVisibility('password', this)"
                                        aria-label="Tampilkan atau sembunyikan password baru"
                                        class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-slate-700 transition cursor-pointer">
                                        <i class="far fa-eye text-sm"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="text-rose-600 text-xs mt-1.5">{{ $pesanErrorId($message, 'password') }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                    Konfirmasi Password
                                </label>
                                <div class="relative">
                                    <input id="password_confirmation" type="password" name="password_confirmation"
                                        placeholder="Ulangi password baru"
                                        class="w-full pl-3.5 pr-11 py-2.5 rounded-xl border text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#272b7a]/20 focus:border-[#272b7a] transition @error('password_confirmation') border-rose-500 bg-rose-50/30 @else border-slate-300 bg-white @enderror">
                                    <button type="button" onclick="togglePasswordVisibility('password_confirmation', this)"
                                        aria-label="Tampilkan atau sembunyikan konfirmasi password"
                                        class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-slate-700 transition cursor-pointer">
                                        <i class="far fa-eye text-sm"></i>
                                    </button>
                                </div>
                                @error('password_confirmation')
                                    <p class="text-rose-600 text-xs mt-1.5">{{ $pesanErrorId($message, 'password_confirmation') }}</p>
                                @enderror
                            </div>
                        </div>

                        <p class="text-xs text-slate-500">
                            Kosongkan kolom password jika tidak ingin mengubah kata sandi.
                        </p>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 bg-slate-50/90 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ url()->previous() }}"
                        class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
                       
                    </a>

                    <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#272b7a] hover:bg-[#1e2263] text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                        <i class="far fa-floppy-disk text-sm"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>

    @push('scripts')
    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';

            if (icon) {
                icon.classList.toggle('fa-eye', !isHidden);
                icon.classList.toggle('fa-eye-slash', isHidden);
            }
        }
    </script>
    @endpush

</x-layouts.app>