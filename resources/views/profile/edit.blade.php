<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya — Bata Butu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body, button, input, select, textarea {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-white text-[#2C3E50] antialiased flex flex-col">
    @php
        $currentUser = $user ?? auth()->user();
        $currentAvatarUrl = method_exists($currentUser, 'avatarUrl')
            ? $currentUser->avatarUrl()
            : asset('images/Doodle masuk.png');
    @endphp

    <div class="w-full">
        <img
            src="{{ asset('images/Pita.png') }}"
            alt="Pita Hiasan Atas"
            class="w-full h-11 object-cover"
        >
    </div>

    <header class="w-full max-w-3xl mx-auto px-4 pt-6 flex items-center justify-between text-sm">
        @php
            $isPustakawan = ($currentUser->role ?? null) === 'pustakawan';
            $backRoute     = $isPustakawan ? route('pustakawan.dashboard') : route('dashboard');
            $backLabel     = $isPustakawan ? '← Kembali ke Dashboard Pustakawan' : '← Kembali ke Rak Pinjamanku';
        @endphp

        <a href="{{ $backRoute }}" class="font-semibold text-[#3E4C59] hover:underline underline-offset-4">
            {{ $backLabel }}
        </a>

        <div class="flex items-center gap-4">
            @unless ($isPustakawan)
                <a href="{{ route('katalog') }}" class="font-semibold text-[#C8A064] hover:underline underline-offset-4">
                    Jelajahi Katalog
                </a>
            @endunless

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button
                    type="submit"
                    class="px-4 py-1.5 rounded-full border border-rose-300 text-rose-600 hover:bg-rose-50 font-semibold text-xs transition cursor-pointer"
                >
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <main class="flex-1 w-full max-w-3xl mx-auto px-4 py-8 space-y-6">
        <div class="flex items-center gap-3">
            <img
                src="{{ $currentAvatarUrl }}"
                alt="Foto Profil {{ $currentUser->name }}"
                class="w-14 h-14 rounded-full object-cover border border-[#C8A064]/60 shrink-0"
            >
            <div>
                <h1 class="text-2xl font-bold text-[#2C3E50]">Profil &amp; Keamanan Akun</h1>
                <p class="text-sm text-slate-600">Perbarui foto profil, nama panggilan, email, atau kata sandi akunmu.</p>
            </div>
        </div>

        @if (session('status') === 'profile-updated')
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Sip! Informasi profil &amp; foto profilmu sudah diperbarui.
            </div>
        @endif

        @if (session('status') === 'email-updated')
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Alamat email barumu berhasil disimpan!
            </div>
        @endif

        @if (session('status') === 'password-updated')
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Kata sandi barumu berhasil disimpan.
            </div>
        @endif

        {{-- Card 1: Informasi Profil & Foto Profil --}}
        <section class="rounded-3xl border border-[#C8A064]/50 bg-white p-6 shadow-xs">
            <h2 class="text-lg font-bold text-[#2C3E50] mb-1">Informasi Profil</h2>
            <p class="text-xs text-slate-500 mb-5">Perbarui foto profil atau nama panggilan yang ditampilkan di aplikasi.</p>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('patch')
                <input type="hidden" name="form_type" value="profile_update">

                <div class="flex flex-col sm:flex-row items-center gap-4 pb-2">
                    <img
                        id="avatar-preview"
                        src="{{ $currentAvatarUrl }}"
                        data-default-src="{{ asset('images/Doodle masuk.png') }}"
                        alt="Pratinjau Foto Profil"
                        class="w-20 h-20 rounded-full object-cover border-2 border-[#C8A064]/70 bg-slate-50 shrink-0"
                    >
                    <div class="flex-1 w-full space-y-2">
                        <label for="avatar" class="block text-xs font-semibold text-[#2C3E50] px-1">
                            Foto Profil (JPG, PNG, WEBP — maks. 2 MB)
                        </label>
                        <input
                            id="avatar"
                            type="file"
                            name="avatar"
                            accept="image/jpeg,image/png,image/webp"
                            class="block w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#C9C86E]/30 file:text-[#2C3E50] hover:file:bg-[#C9C86E]/50 cursor-pointer"
                        >
                        @if ($currentUser->avatar)
                            <label class="inline-flex items-center gap-2 text-xs text-rose-600 cursor-pointer pt-1">
                                <input id="remove_avatar" type="checkbox" name="remove_avatar" value="1" class="rounded border-rose-300 text-rose-600 focus:ring-rose-500">
                                <span>Hapus foto profil saat ini</span>
                            </label>
                        @endif
                        @error('avatar')
                            <p class="mt-1 px-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="name" class="block text-xs font-semibold text-[#2C3E50] mb-1.5 px-2">Nama Lengkap*</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $currentUser->name) }}"
                        required
                        class="w-full px-5 py-3 rounded-full border border-[#C8A064]/80 bg-white text-sm text-slate-700 focus:border-[#3E4C59] focus:outline-none"
                    >
                    @error('name')
                        <p class="mt-1 px-3 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button
                        type="submit"
                        class="py-3 px-6 rounded-full bg-[#3E4C59] hover:bg-[#2F3A44] text-white text-sm font-semibold transition cursor-pointer"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

        {{-- Card 2: Ubah Alamat Email --}}
        <section class="rounded-3xl border border-[#C8A064]/50 bg-white p-6 shadow-xs">
            <h2 class="text-lg font-bold text-[#2C3E50] mb-1">Ubah Alamat Email</h2>
            <p class="text-xs text-slate-500 mb-5">Masukkan alamat email aktif yang baru beserta kata sandi saat ini untuk keamanan.</p>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('patch')
                <input type="hidden" name="form_type" value="email_update">

                <div>
                    <label for="email" class="block text-xs font-semibold text-[#2C3E50] mb-1.5 px-2">Alamat Email*</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $currentUser->email) }}"
                        required
                        class="w-full px-5 py-3 rounded-full border border-[#C8A064]/80 bg-white text-sm text-slate-700 focus:border-[#3E4C59] focus:outline-none"
                    >
                    @error('email', 'updateEmail')
                        <p class="mt-1 px-3 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="current_password_email" class="block text-xs font-semibold text-[#2C3E50] mb-1.5 px-2">Kata Sandi Konfirmasi*</label>
                    <div class="relative flex items-center">
                        <input
                            id="current_password_email"
                            type="password"
                            name="current_password_email"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi saat ini"
                            class="w-full pl-5 pr-12 py-3 rounded-full border border-[#C8A064]/80 bg-white text-sm text-slate-700 focus:border-[#3E4C59] focus:outline-none"
                        >
                        <button
                            type="button"
                            data-toggle-password="current_password_email"
                            aria-label="Lihat atau sembunyikan kata sandi"
                            class="absolute right-4 text-slate-500 hover:text-[#2C3E50] transition cursor-pointer"
                        >
                            <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('current_password_email', 'updateEmail')
                        <p class="mt-1 px-3 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button
                        type="submit"
                        class="py-3 px-6 rounded-full bg-[#3E4C59] hover:bg-[#2F3A44] text-white text-sm font-semibold transition cursor-pointer"
                    >
                        Perbarui Email
                    </button>
                </div>
            </form>
        </section>

        {{-- Card 3: Ubah Kata Sandi --}}
        <section class="rounded-3xl border border-[#C8A064]/50 bg-white p-6 shadow-xs">
            <h2 class="text-lg font-bold text-[#2C3E50] mb-1">Ubah Kata Sandi</h2>
            <p class="text-xs text-slate-500 mb-5">Gunakan kata sandi yang kuat agar akunmu tetap aman.</p>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('put')

                <div>
                    <label for="current_password" class="block text-xs font-semibold text-[#2C3E50] mb-1.5 px-2">Kata Sandi Saat Ini*</label>
                    <div class="relative flex items-center">
                        <input
                            id="current_password"
                            type="password"
                            name="current_password"
                            required
                            autocomplete="current-password"
                            class="w-full pl-5 pr-12 py-3 rounded-full border border-[#C8A064]/80 bg-white text-sm text-slate-700 focus:border-[#3E4C59] focus:outline-none"
                        >
                        <button
                            type="button"
                            data-toggle-password="current_password"
                            aria-label="Lihat atau sembunyikan kata sandi saat ini"
                            class="absolute right-4 text-slate-500 hover:text-[#2C3E50] transition cursor-pointer"
                        >
                            <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('current_password', 'updatePassword')
                        <p class="mt-1 px-3 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-[#2C3E50] mb-1.5 px-2">Kata Sandi Baru*</label>
                    <div class="relative flex items-center">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            class="w-full pl-5 pr-12 py-3 rounded-full border border-[#C8A064]/80 bg-white text-sm text-slate-700 focus:border-[#3E4C59] focus:outline-none"
                        >
                        <button
                            type="button"
                            data-toggle-password="password"
                            aria-label="Lihat atau sembunyikan kata sandi baru"
                            class="absolute right-4 text-slate-500 hover:text-[#2C3E50] transition cursor-pointer"
                        >
                            <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('password', 'updatePassword')
                        <p class="mt-1 px-3 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-[#2C3E50] mb-1.5 px-2">Konfirmasi Kata Sandi Baru*</label>
                    <div class="relative flex items-center">
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            class="w-full pl-5 pr-12 py-3 rounded-full border border-[#C8A064]/80 bg-white text-sm text-slate-700 focus:border-[#3E4C59] focus:outline-none"
                        >
                        <button
                            type="button"
                            data-toggle-password="password_confirmation"
                            aria-label="Lihat atau sembunyikan konfirmasi kata sandi baru"
                            class="absolute right-4 text-slate-500 hover:text-[#2C3E50] transition cursor-pointer"
                        >
                            <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('password_confirmation', 'updatePassword')
                        <p class="mt-1 px-3 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button
                        type="submit"
                        class="py-3 px-6 rounded-full bg-[#3E4C59] hover:bg-[#2F3A44] text-white text-sm font-semibold transition cursor-pointer"
                    >
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </section>

        {{-- Card 4: Hapus Akun Permanen --}}
        <section class="rounded-3xl border border-rose-200 bg-rose-50/40 p-6 shadow-xs">
            <h2 class="text-lg font-bold text-rose-700 mb-1">Hapus Akun</h2>
            <p class="text-xs text-slate-600 mb-5">
                Setelah akun dihapus, seluruh data profil dan riwayat akun akan dihapus secara permanen. Masukkan kata sandi Anda untuk mengonfirmasi.
            </p>

            <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-4">
                @csrf
                @method('delete')

                <div>
                    <label for="delete_password" class="block text-xs font-semibold text-[#2C3E50] mb-1.5 px-2">
                        Kata Sandi Konfirmasi*
                    </label>
                    <div class="relative flex items-center">
                        <input
                            id="delete_password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi saat ini"
                            class="w-full pl-5 pr-12 py-3 rounded-full border border-rose-300 bg-white text-sm text-slate-700 focus:border-rose-500 focus:outline-none"
                        >
                        <button
                            type="button"
                            data-toggle-password="delete_password"
                            aria-label="Lihat atau sembunyikan kata sandi konfirmasi"
                            class="absolute right-4 text-slate-500 hover:text-rose-700 transition cursor-pointer"
                        >
                            <svg data-eye-open xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg data-eye-closed xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    @error('password', 'userDeletion')
                        <p class="mt-1 px-3 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 flex justify-end">
                    <button
                        type="submit"
                        onclick="return confirm('Yakin ingin menghapus akun Anda secara permanen? Tindakan ini tidak dapat dibatalkan.')"
                        class="py-3 px-6 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold transition cursor-pointer"
                    >
                        Hapus Akun Permanen
                    </button>
                </div>
            </form>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const avatarInput = document.getElementById('avatar');
            const avatarPreview = document.getElementById('avatar-preview');
            const removeAvatarCheckbox = document.getElementById('remove_avatar');

            avatarInput?.addEventListener('change', () => {
                const file = avatarInput.files && avatarInput.files[0];
                if (!file || !avatarPreview) return;

                if (removeAvatarCheckbox) {
                    removeAvatarCheckbox.checked = false;
                }

                const reader = new FileReader();
                reader.onload = (e) => {
                    if (typeof e.target?.result === 'string') {
                        avatarPreview.src = e.target.result;
                    }
                };
                reader.readAsDataURL(file);
            });

            removeAvatarCheckbox?.addEventListener('change', () => {
                if (!avatarPreview) return;
                if (removeAvatarCheckbox.checked) {
                    if (avatarInput) avatarInput.value = '';
                    avatarPreview.src = avatarPreview.dataset.defaultSrc || '';
                }
            });

            document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const targetId = btn.getAttribute('data-toggle-password');
                    const input = targetId ? document.getElementById(targetId) : null;
                    if (!input) return;

                    const willShow = input.type === 'password';
                    input.type = willShow ? 'text' : 'password';

                    const eyeOpen = btn.querySelector('[data-eye-open]');
                    const eyeClosed = btn.querySelector('[data-eye-closed]');
                    eyeOpen?.classList.toggle('hidden', willShow);
                    eyeClosed?.classList.toggle('hidden', !willShow);
                });
            });
        });
    </script>
</body>
</html>