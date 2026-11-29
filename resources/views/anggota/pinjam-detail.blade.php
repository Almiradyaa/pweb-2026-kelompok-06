@php
    $status = $status ?? null; // 'antre' | 'dipinjam' | 'dikembalikan' | 'ditolak' | null
    $rawStatus = $rawStatus ?? null;
    $activeNav = $activeNav ?? 'pinjam'; // 'pengaturan' | 'katalog' | 'pinjam'

    $tagStyle = function (string $label): string {
        return match (mb_strtolower(trim($label))) {
            'baru', 'baru tiba' => 'text-[#F2BE85]',
            'anak' => 'text-[#C9C86E]',
            'fiksi' => 'text-[#8FD3EC]',
            'non-fiksi', 'non-fiks' => 'text-[#64748B]',
            default => 'text-slate-400',
        };
    };

    $book = $book ?? null;
    $bookCats = $book ? ($book['categories'] ?? (isset($book['category']) ? [$book['category']] : [])) : [];
    $isNew = $book['is_new'] ?? false;
    $isBorrowed = $status === 'dipinjam';
    $isReturned = $status === 'dikembalikan';
    $isRejected = $status === 'ditolak';

    $pageTitle = match ($status) {
        'dipinjam'     => 'Dipinjam',
        'dikembalikan' => 'Sudah Dikembalikan',
        'ditolak'      => 'Pengajuan Ditolak',
        'antre'        => $rawStatus === 'pending' ? 'Menunggu Persetujuan' : 'Antre',
        default        => 'Detail Peminjaman',
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>batabutu — {{ $pageTitle }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --batabutu-accent: #C9C86E;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        .detail-sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.85rem 0.5rem;
            color: #FFFFFF;
            font-size: 0.8125rem;
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.55);
            border-radius: 0.5rem;
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        .detail-sidebar-link:last-child {
            border-bottom: none;
        }

        .detail-sidebar-link svg {
            width: 1.15rem;
            height: 1.15rem;
            flex-shrink: 0;
            fill: currentColor;
        }

        .detail-sidebar-link:hover,
        .detail-sidebar-link:focus-visible {
            color: #FFFFFF;
            background-color: rgba(255, 255, 255, 0.28);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .detail-sidebar-link:active,
        .detail-sidebar-link.is-active {
            color: #2563EB;
            background-color: rgba(255, 255, 255, 0.34);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="min-h-screen bg-white text-[#2C3E50] antialiased overflow-x-hidden">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Sidebar Kiri --}}
        <aside class="w-full lg:w-60 shrink-0 bg-[#C9C86E] text-white flex flex-col items-center">
            <img
                src="{{ asset('images/Pita.png') }}"
                alt="Pita Hiasan Atas"
                class="w-full h-11 object-cover block shrink-0"
                onerror="this.style.display='none'"
            >

            <div class="w-full px-5 py-6 flex flex-col items-center gap-6">
                <a href="{{ route('home') }}" class="w-full text-2xl font-extrabold tracking-tight text-[#364152] text-center">
                    batabutu
                </a>

                <div class="flex justify-center">
                    <img
                        src="{{ asset('images/Doodle masuk.png') }}"
                        alt="Maskot batabutu"
                        class="w-12 h-12 object-contain"
                        onerror="this.style.display='none'"
                    >
                </div>

                <nav id="sidebar-nav" class="flex flex-col w-full mt-1 gap-1" aria-label="Navigasi Utama">
                    <a
                        href="{{ route('profile.edit') }}"
                        data-nav-key="pengaturan"
                        class="detail-sidebar-link {{ $activeNav === 'pengaturan' ? 'is-active' : '' }}"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd" d="M11.078 2.25c-.917 0-1.699.663-1.85 1.567L9.05 4.889c-.02.12-.115.26-.297.348a7.493 7.493 0 00-.986.57c-.166.115-.334.126-.45.083L6.3 5.508a1.875 1.875 0 00-2.282.819l-.922 1.597a1.875 1.875 0 00.432 2.385l.84.692c.095.078.17.229.154.43a7.614 7.614 0 000 1.139c.016.2-.059.352-.154.43l-.84.692a1.875 1.875 0 00-.432 2.385l.922 1.597a1.875 1.875 0 002.282.818l1.019-.382c.115-.043.283-.031.45.082.312.214.641.405.985.57.182.088.277.228.297.35l.178 1.071c.151.904.933 1.567 1.85 1.567h1.844c.916 0 1.699-.663 1.85-1.567l.178-1.072c.02-.12.114-.26.297-.349.344-.165.673-.356.985-.57.167-.114.335-.125.45-.082l1.02.382a1.875 1.875 0 002.28-.819l.923-1.597a1.875 1.875 0 00-.432-2.385l-.84-.692c-.095-.078-.17-.229-.154-.43a7.614 7.614 0 000-1.139c.016-.2.059-.352.154-.43l.84-.692c.435-.358.6-.94.432-1.385l-.923-1.597a1.875 1.875 0 00-2.28-.818l-1.019.382c-.115.043-.283.031-.45-.082a7.493 7.493 0 00-.985-.57c-.183-.087-.277-.227-.297-.348l-.179-1.072a1.875 1.875 0 00-1.85-1.567h-1.843zM12 15.75a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z" clip-rule="evenodd" />
                        </svg>
                        <span>Pengaturan</span>
                    </a>

                    <a
                        href="{{ route('home') }}"
                        data-nav-key="beranda"
                        class="detail-sidebar-link"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M11.47 3.841a.75.75 0 011.06 0l8.69 8.69a.75.75 0 101.06-1.061l-8.689-8.69a2.25 2.25 0 00-3.182 0l-8.69 8.69a.75.75 0 001.061 1.06l8.69-8.689z" />
                            <path d="M12 5.432l8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 01-.75-.75v-4.5a.75.75 0 00-.75-.75h-3a.75.75 0 00-.75.75V21a.75.75 0 01-.75.75H5.625a1.875 1.875 0 01-1.875-1.875v-6.198a2.29 2.29 0 00.091-.086L12 5.43z" />
                        </svg>
                        <span>Beranda</span>
                    </a>

                    <a
                        href="{{ route('katalog') }}#katalog-buku"
                        data-nav-key="katalog"
                        class="detail-sidebar-link {{ $activeNav === 'katalog' ? 'is-active' : '' }}"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M11.25 4.533A9.707 9.707 0 006 3a9.735 9.735 0 00-3.25.555.75.75 0 00-.5.707v14.25a.75.75 0 001 .707A8.237 8.237 0 016 18.75c1.995 0 3.823.707 5.25 1.886V4.533zM12.75 20.636A8.214 8.214 0 0118 18.75c.966 0 1.89.166 2.75.47a.75.75 0 001-.708V4.262a.75.75 0 00-.5-.707A9.735 9.735 0 0018 3a9.707 9.707 0 00-5.25 1.533v16.103z" />
                        </svg>
                        <span>Katalog Buku</span>
                    </a>

                    <a
                        href="{{ route('dashboard') }}"
                        data-nav-key="pinjam"
                        class="detail-sidebar-link {{ $activeNav === 'pinjam' ? 'is-active' : '' }}"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd" d="M6.32 2.577a49.255 49.255 0 0111.36 0c1.497.174 2.57 1.46 2.57 2.93V21a.75.75 0 01-1.085.67L12 18.089l-7.165 3.583A.75.75 0 013.75 21V5.507c0-1.47 1.073-2.756 2.57-2.93z" clip-rule="evenodd" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </nav>
            </div>
        </aside>

        {{-- Konten Utama Kanan --}}
        <div class="flex-1 min-w-0 bg-white px-6 sm:px-12 pt-6 pb-16">
            <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="text-xl font-extrabold text-[#2C3E50]">
                    batabutu
                </a>

                <div class="flex items-center gap-3 text-xs font-semibold">
                    <a href="{{ route('dashboard') }}" class="px-4 py-1.5 rounded-full bg-[#C9C86E] hover:bg-[#b8b75d] text-white transition">
                        Dashboard
                    </a>
                    <a href="{{ route('katalog') }}" class="px-4 py-1.5 rounded-full border border-slate-200 text-[#2C3E50] hover:bg-slate-50 transition">
                        Katalog
                    </a>
                </div>
            </header>

            <main id="pinjam-detail" class="max-w-5xl space-y-6">
                {{-- Header Judul: Doodle di Kiri Teks Status --}}
                <div class="relative flex items-center justify-center min-h-12">
                    <a
                        href="{{ route('dashboard') }}"
                        aria-label="Kembali ke Dashboard"
                        class="absolute left-0 p-2 -ml-2 text-[#2C3E50] hover:text-slate-600 transition"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>

                    <div class="flex items-center gap-4">
                        <img
                            src="{{ asset($isBorrowed ? 'images/doodle-dipinjam.png' : 'images/doodle-antre.png') }}"
                            alt="Maskot {{ $pageTitle }}"
                            class="w-12 h-12 object-contain shrink-0"
                            onerror="this.style.display='none'"
                        >
                        <h1 class="text-2xl sm:text-[26px] font-black text-[#E6CD78]">
                            {{ $pageTitle }}
                        </h1>
                    </div>
                </div>

                @if (session('success'))
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-xs sm:text-sm font-semibold text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3.5 text-xs sm:text-sm font-semibold text-rose-700">
                        {{ session('error') }}
                    </div>
                @endif

                @if (! $book)
                    <div class="rounded-2xl border border-slate-100 bg-[#FAF9F6] p-10 text-center space-y-4">
                        <p class="text-sm font-semibold text-slate-600">
                            Belum ada data peminjaman atau antrean aktif untuk ditampilkan.
                        </p>
                        <div class="flex flex-wrap items-center justify-center gap-3">
                            <a href="{{ route('katalog') }}" class="px-6 py-2.5 rounded-full bg-[#C9C86E] hover:bg-[#b8b75d] text-white text-xs sm:text-sm font-semibold transition">
                                Jelajahi Katalog
                            </a>
                            <a href="{{ route('dashboard') }}" class="px-6 py-2.5 rounded-full border border-slate-300 text-slate-600 hover:bg-white text-xs sm:text-sm font-semibold transition">
                                Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                @else
                    {{-- Baris Utama: Buku di Kiri, Tahun Rilis & Sinopsis di Samping Kanan --}}
                    <div class="mt-6 sm:mt-10 flex flex-col md:flex-row items-start gap-10 md:gap-14 md:pl-9">
                        {{-- Kiri: Sampul Buku + Judul + Penulis + Kategori --}}
                        <div class="w-full md:w-56 shrink-0 flex flex-col items-center text-center">
                            <div class="w-48 md:w-56 aspect-[2/3] overflow-hidden rounded-lg bg-slate-100 border border-slate-200/80 shadow-xs mb-3.5">
                                <img
                                    src="{{ asset($book['cover']) }}"
                                    alt="{{ $book['title'] }}"
                                    onerror="this.onerror=null; this.src='https://placehold.co/320x480/F8E5C2/2C3E50?text={{ urlencode($book['title']) }}';"
                                    class="w-full h-full object-cover"
                                >
                            </div>

                            <h2 class="text-sm font-bold text-[#2C3E50] leading-snug">
                                {{ $book['title'] }}
                            </h2>
                            <p class="text-xs font-medium text-[#2C3E50]/85 mt-1">
                                {{ $book['author'] }}
                            </p>

                            <div class="flex flex-wrap items-center justify-center gap-1.5 text-xs font-semibold mt-1.5">
                                @if ($isNew)
                                    <span class="{{ $tagStyle('Baru') }}">Baru</span>
                                @endif
                                @if ($isNew && count($bookCats) > 0)
                                    <span class="text-slate-300">&middot;</span>
                                @endif
                                @foreach ($bookCats as $idx => $cat)
                                    <span class="{{ $tagStyle($cat) }}">{{ $cat }}</span>
                                    @if ($idx < count($bookCats) - 1)
                                        <span class="text-slate-300">&middot;</span>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        {{-- Kanan: Tahun Rilis & Sinopsis, Lalu Aksi & Tanggal --}}
                        <div class="flex-1 min-w-0 space-y-7 text-xs sm:text-sm text-[#2C3E50] pt-4 md:pt-16">
                            <div>
                                <span class="font-bold">Tahun rilis:</span>
                                <span class="font-medium">{{ $book['release_year'] }}</span>
                            </div>

                            <p class="leading-relaxed text-[#2C3E50]/90 max-w-2xl">
                                <span class="font-bold text-[#2C3E50]">Sinopsis:</span>
                                {{ $book['synopsis'] }}
                            </p>

                            @if ($isBorrowed)
                                <div class="pt-3 space-y-5">
                                    <div class="flex flex-wrap items-center gap-3">
                                        <a
                                            href="{{ $book['read_url'] }}"
                                            class="px-7 py-2.5 rounded-full bg-[#B9DFEC] hover:bg-[#A6D4E4] text-white text-xs sm:text-sm font-semibold transition shrink-0"
                                        >
                                            Baca E-Book
                                        </a>

                                        @if (! empty($book['early_return_url']))
                                            <form method="POST" action="{{ $book['early_return_url'] }}" onsubmit="return confirm('Kembalikan akses buku ini lebih awal?');">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="px-6 py-2.5 rounded-full border border-[#C96A5B] text-[#C96A5B] hover:bg-rose-50 text-xs sm:text-sm font-semibold transition cursor-pointer"
                                                >
                                                    Kembalikan Lebih Awal
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                    <div class="flex flex-wrap items-start gap-8 sm:gap-12 pt-1">
                                        <div class="text-xs sm:text-sm font-semibold text-[#3E4C59]">
                                            Tanggal Peminjaman: <span class="font-bold">{{ $book['borrowed_at'] }}</span>
                                        </div>

                                        <div class="space-y-1.5 text-xs sm:text-sm">
                                            <div class="font-semibold text-[#3E4C59]">
                                                Kedaluwarsa: <span class="font-bold">{{ $book['expired_at'] }}</span>
                                            </div>
                                            <div class="font-semibold text-[#C8645B]">
                                                Sisa masa: <span class="font-bold">{{ $book['remaining_days'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif ($isReturned)
                                <div class="pt-3 space-y-4">
                                    <div class="flex flex-wrap items-center gap-4">
                                        <span class="px-5 py-2 rounded-full bg-emerald-100 text-emerald-800 text-xs sm:text-sm font-semibold">
                                            Sudah Dikembalikan
                                        </span>
                                        <a
                                            href="{{ $book['detail_buku_url'] }}"
                                            class="px-6 py-2 rounded-full bg-[#D9B67C] hover:bg-[#C8A064] text-white text-xs sm:text-sm font-semibold transition"
                                        >
                                            Lihat Detail / Pinjam Lagi
                                        </a>
                                    </div>
                                    <div class="flex flex-wrap gap-6 text-xs sm:text-sm font-semibold text-[#3E4C59]">
                                        <div>Tanggal Peminjaman: <span class="font-bold">{{ $book['borrowed_at'] }}</span></div>
                                        <div>Tanggal Dikembalikan: <span class="font-bold">{{ $book['returned_at'] }}</span></div>
                                    </div>
                                </div>
                            @elseif ($isRejected)
                                <div class="pt-3 space-y-4">
                                    <div class="flex flex-wrap items-center gap-4">
                                        <span class="px-5 py-2 rounded-full bg-rose-100 text-rose-700 text-xs sm:text-sm font-semibold">
                                            Pengajuan Ditolak
                                        </span>
                                        <a
                                            href="{{ $book['detail_buku_url'] }}"
                                            class="px-6 py-2 rounded-full border border-[#C8A064] text-[#C8A064] hover:bg-[#FAF9F6] text-xs sm:text-sm font-semibold transition"
                                        >
                                            Kembali ke Detail Buku
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="pt-3 flex flex-wrap items-center gap-6 sm:gap-8">
                                    <button
                                        type="button"
                                        disabled
                                        class="px-6 py-2.5 rounded-full bg-[#F7DDA6] text-[#2C3E50] text-xs sm:text-sm font-semibold cursor-not-allowed"
                                    >
                                        {{ $rawStatus === 'pending' ? 'Menunggu Persetujuan' : 'Dalam Antrean (Belum Tersedia)' }}
                                    </button>

                                    <div class="text-xs sm:text-sm font-semibold text-[#3E4C59]">
                                        {{ $rawStatus === 'pending' ? 'Tanggal Pengajuan:' : 'Tersedia Kembali:' }}
                                        <span class="font-bold">{{ $rawStatus === 'pending' ? $book['borrowed_at'] : $book['available_again'] }}</span>
                                    </div>

                                    <div class="text-xs sm:text-sm font-semibold text-[#3E4C59]">
                                        Kedaluwarsa: <span class="font-bold">{{ $book['queue_expired_at'] }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navLinks = Array.from(document.querySelectorAll('.detail-sidebar-link'));

            navLinks.forEach((link) => {
                link.addEventListener('pointerdown', () => {
                    navLinks.forEach((item) => item.classList.remove('is-active'));
                    link.classList.add('is-active');
                });
            });
        });
    </script>
</body>
</html>
