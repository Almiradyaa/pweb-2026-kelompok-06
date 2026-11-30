<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya — Bata Butu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-[#2C3E50] antialiased flex flex-col">
    <div class="w-full">
        <img
            src="{{ asset('images/Pita.png') }}"
            alt="Pita Hiasan Atas"
            class="w-full h-11 object-cover"
        >
    </div>

    <header class="w-full max-w-3xl mx-auto px-4 pt-6 flex items-center justify-between text-sm">
        @php
            $isPustakawan = (auth()->user()->role ?? null) === 'pustakawan';
            $backRoute     = $isPustakawan ? route('pustakawan.dashboard') : route('dashboard');
            $backLabel     = $isPustakawan ? '← Kembali ke Dashboard Pustakawan' : '← Kembali ke Rak Pinjamanku';
        @endphp

        <a href="{{ $backRoute }}" class="font-semibold text-[#3E4C59] hover:underline underline-offset-4">
            {{ $backLabel }}
        </a>

        @unless ($isPustakawan)
            <a href="{{ route('katalog') }}" class="font-semibold text-[#C8A064] hover:underline underline-offset-4">
                Jelajahi Katalog
            </a>
        @endunless
    </header>

    <main class="flex-1 w-full max-w-3xl mx-auto px-4 py-8 space-y-6">
        <div class="flex items-center gap-3">
            <img
                src="{{ asset('images/Doodle masuk.png') }}"
                alt="Maskot Profil"
                class="w-14 h-14 object-contain shrink-0"
            >
            <div>
                <h1 class="text-2xl font-bold text-[#2C3E50]">Profil &amp; Keamanan Akun</h1>
                <p class="text-sm text-slate-600">Perbarui nama panggilan, email, atau kata sandi akunmu.</p>
            </div>
        </div>

        @if (session('status') === 'profile-updated')
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Sip! Informasi profilmu sudah diperbarui.
            </div>
        @endif

        @if (session('status') === 'password-updated')
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Kata sandi barumu berhasil disimpan.
            </div>
        @endif

        {{-- Form Informasi Profil --}}
        <section class="rounded-3xl border border-[#C8A064]/50 bg-white p-6 shadow-xs">
            <h2 class="text-lg font-bold text-[#2C3E50] mb-1">Informasi Profil</h2>
            <p class="text-xs text-slate-500 mb-5">Pastikan nama dan email aktif agar urusan pinjam-meminjam lancar.</p>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('patch')

                <div>
                    <label for="name" class="block text-xs font-semibold text-[#2C3E50] mb-1.5 px-2">Nama Lengkap*</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name ?? auth()->user()->name) }}"
                        required
                        class="w-full px-5 py-3 rounded-full border border-[#C8A064]/80 bg-white text-sm text-slate-700 focus:border-[#3E4C59] focus:outline-none"
                    >
                    @error('name')
                        <p class="mt-1 px-3 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-[#2C3E50] mb-1.5 px-2">Email*</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email ?? auth()->user()->email) }}"
                        required
                        class="w-full px-5 py-3 rounded-full border border-[#C8A064]/80 bg-white text-sm text-slate-700 focus:border-[#3E4C59] focus:outline-none"
                    >
                    @error('email')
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

        {{-- Form Ubah Kata Sandi --}}
        <section class="rounded-3xl border border-[#C8A064]/50 bg-white p-6 shadow-xs">
            <h2 class="text-lg font-bold text-[#2C3E50] mb-1">Ubah Kata Sandi</h2>
            <p class="text-xs text-slate-500 mb-5">Gunakan kata sandi yang kuat agar akunmu tetap aman.</p>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('put')

                <div>
                    <label for="current_password" class="block text-xs font-semibold text-[#2C3E50] mb-1.5 px-2">Kata Sandi Saat Ini*</label>
                    <input
                        id="current_password"
                        type="password"
                        name="current_password"
                        required
                        autocomplete="current-password"
                        class="w-full px-5 py-3 rounded-full border border-[#C8A064]/80 bg-white text-sm text-slate-700 focus:border-[#3E4C59] focus:outline-none"
                    >
                    @error('current_password', 'updatePassword')
                        <p class="mt-1 px-3 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-[#2C3E50] mb-1.5 px-2">Kata Sandi Baru*</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        class="w-full px-5 py-3 rounded-full border border-[#C8A064]/80 bg-white text-sm text-slate-700 focus:border-[#3E4C59] focus:outline-none"
                    >
                    @error('password', 'updatePassword')
                        <p class="mt-1 px-3 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-[#2C3E50] mb-1.5 px-2">Konfirmasi Kata Sandi Baru*</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="w-full px-5 py-3 rounded-full border border-[#C8A064]/80 bg-white text-sm text-slate-700 focus:border-[#3E4C59] focus:outline-none"
                    >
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

        {{-- Form Hapus Akun Permanen --}}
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
                    <input
                        id="delete_password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan kata sandi saat ini"
                        class="w-full px-5 py-3 rounded-full border border-rose-300 bg-white text-sm text-slate-700 focus:border-rose-500 focus:outline-none"
                    >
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
</body>
</html>