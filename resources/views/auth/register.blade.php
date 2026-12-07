<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — batabutu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-[#FAF9F6] text-[#2C3E50] antialiased flex flex-col">
    {{-- Pita Hiasan Atas --}}
    <img
        src="{{ asset('images/Pita.png') }}"
        alt="Pita Hiasan"
        class="w-full h-11 object-cover block shrink-0"
        onerror="this.style.display='none'"
    >

    <main class="flex-1 flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-md bg-white rounded-3xl border border-slate-200/80 shadow-sm px-7 py-8">
            <div class="flex flex-col items-start mb-6">
                <a href="{{ route('home') }}" class="text-xs font-semibold text-[#C8A064] hover:underline mb-3">
                    &larr; Kembali ke Beranda
                </a>
                <img
                    src="{{ asset('images/Doodle masuk.png') }}"
                    alt="Maskot batabutu"
                    class="w-12 h-12 object-contain mb-2"
                    onerror="this.style.display='none'"
                >
                <h1 class="text-2xl font-extrabold text-[#2C3E50]">Daftar Akun</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Buat akun anggota baru untuk meminjam buku dan masuk antrean di batabutu.
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nama Lengkap*
                    </label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Nama lengkapmu"
                        class="w-full px-4 py-2.5 rounded-full border border-[#C8A064] bg-white text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#C9C86E]/60"
                    >
                    @error('name')
                        <p class="mt-1.5 px-3 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Email*
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        placeholder="nama@email.com"
                        class="w-full px-4 py-2.5 rounded-full border border-[#C8A064] bg-white text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#C9C86E]/60"
                    >
                    @error('email')
                        <p class="mt-1.5 px-3 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Kata sandi*
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="w-full px-4 py-2.5 rounded-full border border-[#C8A064] bg-white text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#C9C86E]/60"
                    >
                    @error('password')
                        <p class="mt-1.5 px-3 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Konfirmasi kata sandi*
                    </label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi kata sandi"
                        class="w-full px-4 py-2.5 rounded-full border border-[#C8A064] bg-white text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#C9C86E]/60"
                    >
                    @error('password_confirmation')
                        <p class="mt-1.5 px-3 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full py-3 rounded-full bg-[#3E4C59] hover:bg-[#2C3E50] text-white text-sm font-semibold transition cursor-pointer mt-2"
                >
                    Lanjut
                </button>
            </form>

            <p class="text-center text-xs text-slate-600 mt-6">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-[#2C3E50] underline hover:text-[#C8A064]">
                    Masuk
                </a>
            </p>
        </div>
    </main>
</body>
</html>