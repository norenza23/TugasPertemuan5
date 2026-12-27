@php
    $authUser = auth()->user();
    $authName = $authUser->nama ?? $authUser->name ?? 'Pengguna';
    $authInitial = mb_strtoupper(mb_substr(trim($authName), 0, 1));

    $pesanErrorProfil = function (string $message, string $field = ''): string {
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

<header class="bg-base-100 border-b border-base-300 h-16 flex items-center px-6 gap-4 sticky top-0 z-30 shadow-sm">

    {{-- Mobile Hamburger --}}
    <button onclick="toggleSidebar()" class="btn btn-square btn-ghost lg:hidden">
        <i data-lucide="menu" class="w-5 h-5"></i>
    </button>

    {{-- Breadcrumb --}}
    <div class="flex-1">
        <div class="flex items-center gap-2 text-sm">
            <span class="text-base-content/50">Poliklinik</span>
            <i data-lucide="chevron-right" class="w-4 h-4 text-base-content/30"></i>
            <span class="font-semibold text-base-content">
                {{ $title ?? 'Dashboard' }}
            </span>
        </div>
    </div>

    {{-- Fullscreen --}}
    <button onclick="toggleFullscreen()" class="btn btn-square btn-ghost">
        <i id="fsIcon" class="fas fa-expand w-5 h-5"></i>
    </button>

    {{-- User Info Dropdown --}}
    <div id="profileDropdownWrapper" class="relative">
        <button id="profileDropdownBtn"
                type="button"
                onclick="toggleProfileDropdown(event)"
                aria-expanded="false"
                aria-controls="profileDropdownMenu"
                class="flex items-center gap-3 cursor-pointer rounded-xl px-2 py-1 hover:bg-base-200 transition text-left">
            <div class="text-right hidden sm:block">
                <div class="text-sm font-semibold leading-tight">
                    {{ $authName }}
                </div>
                <div class="text-xs text-base-content/50 leading-tight">
                    {{ $authUser->role ?? 'Admin Sistem' }}
                </div>
            </div>

            <div class="avatar">
                <div class="w-10 h-10 rounded-full bg-[#272b7a] text-white flex items-center justify-center">
                    <span class="text-sm font-semibold leading-none">
                        {{ $authInitial }}
                    </span>
                </div>
            </div>

            <i data-lucide="chevron-down" class="w-4 h-4 text-base-content/50 hidden sm:block"></i>
        </button>

        <ul id="profileDropdownMenu"
            class="hidden absolute right-0 menu bg-base-100 rounded-box z-50 w-52 p-2 shadow-lg border border-base-300 mt-2">
            <li class="menu-title px-3 py-1.5 text-xs text-base-content/50">
                Akun Pengguna
            </li>
            <li>
                <button type="button" onclick="openEditProfileModal(event)" class="flex items-center gap-2.5 w-full text-left">
                    <i class="fas fa-user-edit w-4 text-center"></i>
                    <span>Edit Profil</span>
                </button>
            </li>
        </ul>
    </div>

</header>

{{-- Pop-up Modal Edit Profil --}}
<div id="editProfileModal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="editProfileModalTitle"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4"
     onclick="handleProfileBackdropClick(event)">
    <div class="bg-white w-full max-w-xl shadow-2xl rounded-2xl border border-slate-200/90 overflow-hidden max-h-[92vh] flex flex-col"
         onclick="event.stopPropagation()">

        {{-- Modal Header --}}
        <div class="px-6 py-5 border-b border-slate-100 flex items-start justify-between gap-4 shrink-0">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-full bg-[#272b7a] text-white font-semibold text-base flex items-center justify-center shrink-0">
                    {{ $authInitial }}
                </div>
                <div>
                    <h3 id="editProfileModalTitle" class="text-xl font-bold text-slate-900 leading-tight">
                        Edit Profil
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Kelola informasi akun &amp; kata sandi {{ $authUser->nama ?? $authUser->name ?? 'admin' }}.
                    </p>
                </div>
            </div>

            <button type="button"
                    onclick="closeEditProfileModal()"
                    aria-label="Tutup popup edit profil"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition cursor-pointer shrink-0">
                <i class="fas fa-xmark text-base"></i>
            </button>
        </div>

        {{-- Modal Body / Form --}}
        <form action="{{ route('profile.update') }}" method="POST" novalidate class="flex flex-col min-h-0 flex-1">
            @csrf
            @method('PATCH')

            <div class="px-6 py-5 space-y-5 overflow-y-auto">
                @if($errors->any())
                    <div class="flex items-center gap-2.5 text-sm text-white font-medium bg-rose-500 py-2.5 px-4 rounded-xl">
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
                        <label for="profile_nama" class="block text-sm font-semibold text-slate-800 mb-1.5">
                            Nama Lengkap
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                <i class="far fa-user text-sm"></i>
                            </span>
                            <input id="profile_nama"
                                   type="text"
                                   name="nama"
                                   value="{{ old('nama', $authUser->nama ?? $authUser->name ?? '') }}"
                                   placeholder="Masukkan nama lengkap"
                                   class="w-full pl-10 pr-4 py-2.5 rounded-xl border text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#272b7a]/20 focus:border-[#272b7a] transition @error('nama') border-rose-500 bg-rose-50/30 @else border-slate-300 bg-white @enderror">
                        </div>
                        @error('nama')
                            <span class="block text-rose-600 text-xs mt-1.5">{{ $pesanErrorProfil($message, 'nama') }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="profile_email" class="block text-sm font-semibold text-slate-800 mb-1.5">
                            Alamat Email
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                <i class="far fa-envelope text-sm"></i>
                            </span>
                            <input id="profile_email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email', $authUser->email ?? '') }}"
                                   placeholder="Masukkan alamat email"
                                   class="w-full pl-10 pr-4 py-2.5 rounded-xl border text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#272b7a]/20 focus:border-[#272b7a] transition @error('email') border-rose-500 bg-rose-50/30 @else border-slate-300 bg-white @enderror">
                        </div>
                        @error('email')
                            <span class="block text-rose-600 text-xs mt-1.5">{{ $pesanErrorProfil($message, 'email') }}</span>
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
                        <label for="profile_current_password" class="block text-sm font-semibold text-slate-800 mb-1.5">
                            Password Lama
                        </label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
                                <i class="fas fa-lock text-xs"></i>
                            </span>
                            <input id="profile_current_password"
                                   type="password"
                                   name="current_password"
                                   placeholder="Masukkan password saat ini"
                                   class="w-full pl-10 pr-11 py-2.5 rounded-xl border text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#272b7a]/20 focus:border-[#272b7a] transition @error('current_password') border-rose-500 bg-rose-50/30 @else border-slate-300 bg-white @enderror">
                            <button type="button"
                                    onclick="toggleProfilePassword('profile_current_password', this)"
                                    aria-label="Tampilkan atau sembunyikan password lama"
                                    class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-slate-700 transition cursor-pointer">
                                <i class="far fa-eye text-sm"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <span class="block text-rose-600 text-xs mt-1.5">{{ $pesanErrorProfil($message, 'current_password') }}</span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="profile_password" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                Password Baru
                            </label>
                            <div class="relative">
                                <input id="profile_password"
                                       type="password"
                                       name="password"
                                       placeholder="Minimal 8 karakter"
                                       class="w-full pl-3.5 pr-11 py-2.5 rounded-xl border text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#272b7a]/20 focus:border-[#272b7a] transition @error('password') border-rose-500 bg-rose-50/30 @else border-slate-300 bg-white @enderror">
                                <button type="button"
                                        onclick="toggleProfilePassword('profile_password', this)"
                                        aria-label="Tampilkan atau sembunyikan password baru"
                                        class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-slate-700 transition cursor-pointer">
                                    <i class="far fa-eye text-sm"></i>
                                </button>
                            </div>
                            @error('password')
                                <span class="block text-rose-600 text-xs mt-1.5">{{ $pesanErrorProfil($message, 'password') }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="profile_password_confirmation" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                Konfirmasi Password
                            </label>
                            <div class="relative">
                                <input id="profile_password_confirmation"
                                       type="password"
                                       name="password_confirmation"
                                       placeholder="Ulangi password baru"
                                       class="w-full pl-3.5 pr-11 py-2.5 rounded-xl border text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#272b7a]/20 focus:border-[#272b7a] transition @error('password_confirmation') border-rose-500 bg-rose-50/30 @else border-slate-300 bg-white @enderror">
                                <button type="button"
                                        onclick="toggleProfilePassword('profile_password_confirmation', this)"
                                        aria-label="Tampilkan atau sembunyikan konfirmasi password"
                                        class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-slate-700 transition cursor-pointer">
                                    <i class="far fa-eye text-sm"></i>
                                </button>
                            </div>
                            @error('password_confirmation')
                                <span class="block text-rose-600 text-xs mt-1.5">{{ $pesanErrorProfil($message, 'password_confirmation') }}</span>
                            @enderror
                        </div>
                    </div>

                    <p class="text-xs text-slate-500">
                        Kosongkan kolom password jika tidak ingin mengubah kata sandi.
                    </p>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="px-6 py-4 bg-slate-50/90 border-t border-slate-100 flex items-center justify-end gap-3 shrink-0">
                <button type="button"
                        onclick="closeEditProfileModal()"
                        class="px-5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#272b7a] hover:bg-[#1e2263] text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                    <i class="far fa-floppy-disk text-sm"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>

<script>
    function toggleFullscreen() {
        const icon = document.getElementById('fsIcon');

        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen();
            icon.classList.remove('fa-expand');
            icon.classList.add('fa-compress');
        } else {
            document.exitFullscreen();
            icon.classList.remove('fa-compress');
            icon.classList.add('fa-expand');
        }
    }

    function closeProfileDropdown() {
        const menu = document.getElementById('profileDropdownMenu');
        const btn = document.getElementById('profileDropdownBtn');

        if (!menu || !btn) return;
        menu.classList.add('hidden');
        btn.setAttribute('aria-expanded', 'false');
    }

    function toggleProfileDropdown(event) {
        event.stopPropagation();

        const menu = document.getElementById('profileDropdownMenu');
        const btn = document.getElementById('profileDropdownBtn');

        if (!menu || !btn) return;

        const isHidden = menu.classList.contains('hidden');
        if (isHidden) {
            menu.classList.remove('hidden');
            btn.setAttribute('aria-expanded', 'true');
        } else {
            closeProfileDropdown();
        }
    }

    function toggleProfilePassword(inputId, btn) {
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

    function openEditProfileModal(event) {
        if (event) event.stopPropagation();
        closeProfileDropdown();

        const modal = document.getElementById('editProfileModal');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditProfileModal() {
        const modal = document.getElementById('editProfileModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function handleProfileBackdropClick(event) {
        if (event.target.id === 'editProfileModal') {
            closeEditProfileModal();
        }
    }

    document.addEventListener('click', function (event) {
        const wrapper = document.getElementById('profileDropdownWrapper');
        if (wrapper && !wrapper.contains(event.target)) {
            closeProfileDropdown();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeProfileDropdown();
            closeEditProfileModal();
        }
    });

    @if($errors->has('nama') || $errors->has('email') || $errors->has('current_password') || $errors->has('password') || $errors->has('password_confirmation'))
        document.addEventListener('DOMContentLoaded', function () {
            openEditProfileModal();
        });
    @endif
</script>