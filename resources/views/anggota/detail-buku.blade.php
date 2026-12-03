@php
    $activeNav = $activeNav ?? 'katalog'; // 'pengaturan' | 'katalog' | 'pinjam'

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
    $similarBooks = $similarBooks ?? [];
    $pinjamanAktif = $pinjamanAktif ?? null;

    $bookCats = $book ? ($book['categories'] ?? (isset($book['category']) ? [$book['category']] : [])) : [];
    $isNew = $book['is_new'] ?? false;
    $stock = (int) ($book['stock'] ?? 0);
    $isAvailable = $stock > 0;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>batabutu — {{ $book['title'] ?? 'Detail Buku' }}</title>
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
    <div class="min-h-screen lg:h-screen lg:overflow-hidden flex flex-col lg:flex-row">
        {{-- Sidebar Kiri --}}
        <aside class="w-full lg:w-60 lg:h-full lg:overflow-y-auto shrink-0 bg-[#C9C86E] text-white flex flex-col items-center">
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

                <nav id="detail-sidebar-nav" class="flex flex-col w-full mt-1 gap-1" aria-label="Navigasi Utama">
                    @auth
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
                    @else
                        <a
                            href="{{ route('login') }}"
                            data-nav-key="auth"
                            class="detail-sidebar-link"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                            </svg>
                            <span>Daftar/Masuk</span>
                        </a>
                    @endauth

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
                        href="{{ route('katalog') }}"
                        data-nav-key="katalog"
                        class="detail-sidebar-link {{ $activeNav === 'katalog' ? 'is-active' : '' }}"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M11.25 4.533A9.707 9.707 0 006 3a9.735 9.735 0 00-3.25.555.75.75 0 00-.5.707v14.25a.75.75 0 001 .707A8.237 8.237 0 016 18.75c1.995 0 3.823.707 5.25 1.886V4.533zM12.75 20.636A8.214 8.214 0 0118 18.75c.966 0 1.89.166 2.75.47a.75.75 0 001-.708V4.262a.75.75 0 00-.5-.707A9.735 9.735 0 0018 3a9.707 9.707 0 00-5.25 1.533v16.103z" />
                        </svg>
                        <span>Katalog Buku</span>
                    </a>

                    @auth
                        <a
                            href="{{ auth()->user()->isPustakawan() ? route('pustakawan.dashboard') : route('dashboard') }}"
                            data-nav-key="pinjam"
                            class="detail-sidebar-link {{ $activeNav === 'pinjam' ? 'is-active' : '' }}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd" d="M6.32 2.577a49.255 49.255 0 0111.36 0c1.497.174 2.57 1.46 2.57 2.93V21a.75.75 0 01-1.085.67L12 18.089l-7.165 3.583A.75.75 0 013.75 21V5.507c0-1.47 1.073-2.756 2.57-2.93z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ auth()->user()->isPustakawan() ? 'Dashboard' : 'Rak Pinjamanku' }}</span>
                        </a>
                    @endauth
                </nav>
            </div>
        </aside>

        {{-- Konten Utama Kanan --}}
        <div class="flex-1 min-w-0 lg:h-full lg:overflow-y-auto bg-white scroll-smooth px-6 sm:px-12 pt-6 pb-16">
            <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="text-xl font-extrabold text-[#2C3E50]">
                    batabutu
                </a>

                <div class="flex items-center gap-3 text-xs font-semibold">
                    @guest
                        <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-full border border-[#C8A064] text-[#C8A064] hover:bg-[#FAF9F6] transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-full bg-[#D9B67C] hover:bg-[#C8A064] text-white transition">
                            Daftar
                        </a>
                    @else
                        <a href="{{ auth()->user()->isPustakawan() ? route('pustakawan.dashboard') : route('dashboard') }}" class="px-4 py-1.5 rounded-full bg-[#C9C86E] hover:bg-[#b8b75d] text-white transition">
                            {{ auth()->user()->isPustakawan() ? 'Dashboard' : 'Rak Pinjamanku' }}
                        </a>
                        <a href="{{ route('profile.edit') }}" class="px-4 py-1.5 rounded-full border border-slate-200 text-[#2C3E50] hover:bg-slate-50 transition">
                            Profil
                        </a>
                    @endguest
                </div>
            </header>

            <main id="detail-buku-main" class="max-w-5xl space-y-6">
                {{-- Header Judul: Panah Kembali + Doodle di Kiri Teks "Detail Buku" --}}
                <div class="relative flex items-center justify-center min-h-12">
                    <a
                        href="{{ route('katalog') }}#katalog-buku"
                        aria-label="Kembali ke Katalog Buku"
                        class="absolute left-0 p-2 -ml-2 text-[#2C3E50] hover:text-slate-600 transition"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>

                    <div class="flex items-center gap-4">
                        <img
                            src="{{ asset('images/doodle-detail-buku.png') }}"
                            alt="Maskot Detail Buku"
                            class="w-12 h-12 object-contain shrink-0"
                            onerror="this.style.display='none'"
                        >
                        <h1 class="text-2xl sm:text-[26px] font-black text-[#2C3E50]">
                            Detail Buku
                        </h1>
                    </div>
                </div>

                {{-- Pesan Sukses / Error / Validasi Server --}}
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

                @if ($errors->any())
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-3.5 text-xs sm:text-sm text-rose-700 space-y-1">
                        @foreach ($errors->all() as $error)
                            <p class="font-semibold">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if (! $book)
                    <div class="rounded-2xl border border-slate-100 bg-[#FAF9F6] p-10 text-center space-y-4">
                        <p class="text-sm font-semibold text-slate-600">
                            Buku yang kamu cari belum tersedia di katalog.
                        </p>
                        <a href="{{ route('katalog') }}" class="inline-flex px-6 py-2.5 rounded-full bg-[#C9C86E] hover:bg-[#b8b75d] text-white text-xs sm:text-sm font-semibold transition">
                            Kembali ke Katalog
                        </a>
                    </div>
                @else
                    {{-- Bagian Utama Detail: Buku di Kiri, Tahun Rilis/Stok/Sinopsis/Tombol di Kanan --}}
                    <div class="flex flex-col md:flex-row items-start gap-12 md:gap-14 md:pl-9">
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

                            <h2 class="text-sm font-bold text-[#334155] leading-snug">
                                {{ $book['title'] }}
                            </h2>
                            <p class="text-xs font-semibold text-slate-600 mt-1">
                                {{ $book['author'] }}
                            </p>

                            <div class="flex flex-wrap items-center justify-center gap-1.5 text-xs font-semibold mt-1.5">
                                @if ($isNew)
                                    <span class="{{ $tagStyle('Baru') }}">Baru</span>
                                @endif
                                @if ($isNew && count($bookCats) > 0)
                                    <span class="text-slate-400">&middot;</span>
                                @endif
                                @foreach ($bookCats as $idx => $cat)
                                    <span class="{{ $tagStyle($cat) }}">{{ $cat }}</span>
                                    @if ($idx < count($bookCats) - 1)
                                        <span class="text-slate-400">&middot;</span>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        {{-- Kanan: Tahun Rilis & Stok, Sinopsis, Tombol Pinjam / Antre --}}
                        <div class="flex-1 min-w-0 space-y-6 text-xs sm:text-sm text-[#2C3E50] pt-2 md:pt-16">
                            <div class="flex flex-wrap items-center justify-between gap-4">
                                <div>
                                    <span class="font-bold">Tahun rilis:</span>
                                    <span class="font-medium">{{ $book['release_year'] }}</span>
                                </div>

                                <div class="flex items-center gap-2.5 shrink-0">
                                    <span class="font-bold text-[#2C3E50]">
                                        {{ $isAvailable ? 'Tersedia untuk dipinjam:' : 'Stok habis (Antre):' }}
                                    </span>
                                    <span
                                        id="detail-stock-badge"
                                        class="w-7 h-7 rounded-full text-white text-xs font-bold flex items-center justify-center shadow-xs {{ $isAvailable ? 'bg-[#C9C86E]' : 'bg-[#C96A5B]' }}"
                                    >
                                        {{ $stock }}
                                    </span>
                                </div>
                            </div>

                            <p class="leading-relaxed text-[#2C3E50]/90 max-w-2xl">
                                <span class="font-bold text-[#2C3E50]">Sinopsis:</span>
                                {{ $book['synopsis'] }}
                            </p>

                            <div class="pt-2 flex flex-wrap items-center gap-3">
                                @if ($pinjamanAktif)
                                    @if ($pinjamanAktif->status === 'dipinjam')
                                        <a
                                            href="{{ route('buku.baca', ['id' => $book['id']]) }}"
                                            class="px-7 py-2 rounded-full bg-[#B9DFEC] hover:bg-[#A6D4E4] text-white text-xs sm:text-sm font-semibold transition"
                                        >
                                            Baca E-Book
                                        </a>
                                    @endif
                                    <a
                                        href="{{ route('pinjam.detail', ['id' => $pinjamanAktif->id]) }}"
                                        class="px-6 py-2 rounded-full border border-[#C8A064] text-[#C8A064] hover:bg-[#FAF9F6] text-xs sm:text-sm font-semibold transition"
                                    >
                                        {{ $pinjamanAktif->status === 'dipinjam' ? 'Lihat Status Pinjaman' : ($pinjamanAktif->status === 'pending' ? 'Menunggu Persetujuan' : 'Dalam Antrean') }}
                                    </a>
                                @elseif (auth()->check() && auth()->user()->isPustakawan())
                                    <a
                                        href="{{ route('buku.edit', $book['id']) }}"
                                        class="px-6 py-2 rounded-full border border-[#C8A064] text-[#C8A064] hover:bg-[#FAF9F6] text-xs sm:text-sm font-semibold transition"
                                    >
                                        Kelola Buku (Pustakawan)
                                    </a>
                                @elseif ($isAvailable)
                                    <button
                                        id="open-borrow-modal-btn"
                                        type="button"
                                        class="px-7 py-2 rounded-full bg-[#F2D399] hover:bg-[#E7C27D] text-white text-xs sm:text-sm font-semibold transition cursor-pointer"
                                    >
                                        Pinjam
                                    </button>
                                @else
                                    <button
                                        id="open-queue-modal-btn"
                                        type="button"
                                        class="px-7 py-2 rounded-full bg-[#C96A5B] hover:bg-[#b55a4c] text-white text-xs sm:text-sm font-semibold transition cursor-pointer"
                                    >
                                        Antre
                                    </button>
                                @endif

                                @guest
                                    <a href="{{ route('login') }}" class="text-xs font-semibold text-[#C8A064] hover:underline">
                                        Masuk sebagai anggota untuk meminjam
                                    </a>
                                @endguest
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Toast / Feedback Banner --}}
                <div class="flex justify-center pt-1">
                    <div
                        id="action-feedback-toast"
                        role="status"
                        aria-live="polite"
                        class="hidden w-full max-w-md px-8 py-4 rounded-2xl bg-white border border-slate-100 shadow-[0_10px_28px_rgba(44,62,80,0.10)] text-center text-sm font-semibold text-[#2C3E50]"
                    >
                        <span id="action-feedback-text"></span>
                    </div>
                </div>

                {{-- Section Buku Lain yang Mirip --}}
                <section id="buku-lain-yang-mirip" class="mt-10 sm:mt-12 space-y-6 md:pl-4">
                    <div class="flex items-center gap-3 md:pl-4">
                        <img
                            src="{{ asset('images/doodle-populer.png') }}"
                            alt="Maskot Buku Lain yang Mirip"
                            class="w-10 h-10 object-contain shrink-0"
                            onerror="this.style.display='none'"
                        >
                        <h2 class="text-lg sm:text-xl font-bold text-[#2C3E50]">
                            Buku lain yang mirip
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-x-8 gap-y-8 md:pl-4">
                        @forelse ($similarBooks as $sim)
                            @php
                                $simCats = $sim['categories'] ?? (isset($sim['category']) ? [$sim['category']] : []);
                                $simIsNew = $sim['is_new'] ?? false;
                                $simStock = (int) ($sim['stock'] ?? 0);
                                $simUrl = $sim['url'] ?? (isset($sim['id']) ? route('buku.detail.view', ['id' => $sim['id']]) : route('katalog'));
                            @endphp
                            <article class="group flex flex-col items-center text-center">
                                <a
                                    href="{{ $simUrl }}"
                                    class="relative w-44 sm:w-48 aspect-[3/4] rounded-xl overflow-hidden bg-slate-100 border border-slate-200/80 shadow-xs group-hover:shadow-md transition duration-200 mb-3 block"
                                >
                                    <img
                                        src="{{ asset($sim['cover']) }}"
                                        alt="{{ $sim['title'] }}"
                                        onerror="this.onerror=null; this.src='https://placehold.co/300x400/F8E5C2/2C3E50?text={{ urlencode($sim['title']) }}';"
                                        class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-200"
                                    >
                                    <span
                                        class="absolute bottom-2.5 right-2.5 w-7 h-7 rounded-full text-white text-xs font-bold flex items-center justify-center shadow-xs {{ $simStock > 0 ? 'bg-[#C9C86E]' : 'bg-[#C96A5B]' }}"
                                    >
                                        {{ $simStock }}
                                    </span>
                                </a>

                                <a href="{{ $simUrl }}" class="text-xs sm:text-sm font-bold text-[#334155] hover:text-[#2563EB] line-clamp-1 transition">
                                    {{ $sim['title'] }}
                                </a>
                                <p class="text-[11px] sm:text-xs font-semibold text-slate-600 line-clamp-1 mt-0.5">
                                    {{ $sim['author'] }}
                                </p>

                                <div class="flex flex-wrap items-center justify-center gap-1.5 text-[11px] sm:text-xs font-semibold mt-1">
                                    @if ($simIsNew)
                                        <span class="{{ $tagStyle('Baru') }}">Baru</span>
                                    @endif
                                    @foreach ($simCats as $cat)
                                        <span class="{{ $tagStyle($cat) }}">{{ $cat }}</span>
                                    @endforeach
                                </div>
                            </article>
                        @empty
                            <p class="col-span-full text-xs sm:text-sm text-slate-400 py-4">
                                Belum ada rekomendasi buku lainnya.
                            </p>
                        @endforelse
                    </div>
                </section>
            </main>
        </div>
    </div>

    @if ($book)
        {{-- Modal Konfirmasi: Pinjam Buku? --}}
        <div
            id="borrow-confirm-modal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="borrow-modal-title"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-black/15 px-4"
        >
            <div class="w-full max-w-md rounded-2xl bg-white border border-slate-100 shadow-[0_14px_36px_rgba(44,62,80,0.14)] overflow-hidden">
                <div class="p-6 space-y-3 text-left">
                    <h3 id="borrow-modal-title" class="text-sm sm:text-base font-bold text-[#2C3E50]">
                        Pinjam buku?
                    </h3>
                    <div class="space-y-1 text-xs sm:text-sm font-medium text-[#3E4C59]">
                        <p>Tanggal peminjaman: {{ $book['borrow_date'] }}</p>
                        <p>Jatuh tempo: {{ $book['due_date'] }}.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('pinjam.store') }}" id="borrow-confirm-form" class="divide-y divide-slate-200/80 border-t border-slate-200/80">
                    @csrf
                    <input type="hidden" name="buku_id" value="{{ $book['id'] }}">
                    <button
                        type="button"
                        data-close-modal="borrow-confirm-modal"
                        class="w-full py-3.5 text-center text-xs sm:text-sm font-semibold text-[#C96A5B] bg-[#EFEFEF]/80 hover:bg-[#E5E5E5] transition cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="w-full py-3.5 text-center text-xs sm:text-sm font-semibold text-[#2C3E50] bg-[#EFEFEF]/80 hover:bg-[#E5E5E5] transition cursor-pointer"
                    >
                        Pinjam
                    </button>
                </form>
            </div>
        </div>

        {{-- Modal Konfirmasi: Masuk Antrean? --}}
        <div
            id="queue-confirm-modal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="queue-modal-title"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-black/15 px-4"
        >
            <div class="w-full max-w-md rounded-2xl bg-white border border-slate-100 shadow-[0_14px_36px_rgba(44,62,80,0.14)] overflow-hidden">
                <div class="p-6 space-y-3 text-left">
                    <h3 id="queue-modal-title" class="text-sm sm:text-base font-bold text-[#2C3E50]">
                        Masuk antrean?
                    </h3>
                    <p class="text-xs sm:text-sm font-medium text-[#3E4C59]">
                        Kuota lisensi buku sedang penuh karena dipinjam anggota lain.
                    </p>
                    <div class="space-y-1 text-xs sm:text-sm font-medium text-[#3E4C59]">
                        <p>Estimasi tersedia kembali: {{ $book['available_again'] }}</p>
                        <p>Estimasi pengembalian: {{ $book['return_date'] }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('pinjam.store') }}" id="queue-confirm-form" class="divide-y divide-slate-200/80 border-t border-slate-200/80">
                    @csrf
                    <input type="hidden" name="buku_id" value="{{ $book['id'] }}">
                    <button
                        type="button"
                        data-close-modal="queue-confirm-modal"
                        class="w-full py-3.5 text-center text-xs sm:text-sm font-semibold text-[#C96A5B] bg-[#EFEFEF]/80 hover:bg-[#E5E5E5] transition cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="w-full py-3.5 text-center text-xs sm:text-sm font-semibold text-[#2C3E50] bg-[#EFEFEF]/80 hover:bg-[#E5E5E5] transition cursor-pointer"
                    >
                        Antre
                    </button>
                </form>
            </div>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navLinks = Array.from(document.querySelectorAll('#detail-sidebar-nav .detail-sidebar-link'));
            navLinks.forEach((link) => {
                link.addEventListener('pointerdown', () => {
                    navLinks.forEach((item) => item.classList.remove('is-active'));
                    link.classList.add('is-active');
                });
            });

            const borrowModal = document.getElementById('borrow-confirm-modal');
            const queueModal = document.getElementById('queue-confirm-modal');
            const openBorrowBtn = document.getElementById('open-borrow-modal-btn');
            const openQueueBtn = document.getElementById('open-queue-modal-btn');

            function openModal(modalEl) {
                if (!modalEl) return;
                modalEl.classList.remove('hidden');
                modalEl.classList.add('flex');
            }

            function closeModal(modalEl) {
                if (!modalEl) return;
                modalEl.classList.add('hidden');
                modalEl.classList.remove('flex');
            }

            openBorrowBtn?.addEventListener('click', () => openModal(borrowModal));
            openQueueBtn?.addEventListener('click', () => openModal(queueModal));

            document.querySelectorAll('[data-close-modal]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    closeModal(document.getElementById(btn.dataset.closeModal));
                });
            });

            [borrowModal, queueModal].forEach((modalEl) => {
                modalEl?.addEventListener('click', (e) => {
                    if (e.target === modalEl) closeModal(modalEl);
                });
            });
        });
    </script>
</body>
</html>