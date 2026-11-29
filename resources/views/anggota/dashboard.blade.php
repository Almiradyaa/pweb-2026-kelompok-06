@php
    $userName = $userName ?? (auth()->user()->name ?? 'Anggota');
    $ringkasan = $ringkasan ?? [
        'menunggu' => 0,
        'dipinjam' => 0,
        'dikembalikan' => 0,
    ];
    $riwayatPinjam = $riwayatPinjam ?? collect();
    $coverUrls = $coverUrls ?? [];

    $statusBadge = function (?string $status): array {
        return match ($status) {
            'dipinjam'     => ['label' => 'Sedang Dipinjam', 'classes' => 'bg-[#C9C86E]/20 text-[#6F6E25] border-[#C9C86E]/50'],
            'pending'      => ['label' => 'Menunggu Persetujuan', 'classes' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'waitlist'     => ['label' => 'Dalam Antrean', 'classes' => 'bg-[#F7DDA6]/40 text-[#8B6422] border-[#F2D399]'],
            'dikembalikan' => ['label' => 'Sudah Dikembalikan', 'classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'ditolak'      => ['label' => 'Ditolak', 'classes' => 'bg-rose-50 text-rose-700 border-rose-200'],
            default        => ['label' => ucfirst((string) $status), 'classes' => 'bg-slate-100 text-slate-600 border-slate-200'],
        };
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>batabutu — Dashboard Anggota</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .dashboard-sidebar-link {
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

        .dashboard-sidebar-link:last-child {
            border-bottom: none;
        }

        .dashboard-sidebar-link svg {
            width: 1.15rem;
            height: 1.15rem;
            flex-shrink: 0;
            fill: currentColor;
        }

        .dashboard-sidebar-link:hover,
        .dashboard-sidebar-link:focus-visible {
            color: #FFFFFF;
            background-color: rgba(255, 255, 255, 0.28);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .dashboard-sidebar-link.is-active {
            color: #2563EB;
            background-color: rgba(255, 255, 255, 0.34);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .dash-filter-tab {
            padding: 0.45rem 1.05rem;
            border-radius: 9999px;
            border: 1px solid #E2E8F0;
            background-color: #FFFFFF;
            color: #475569;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .dash-filter-tab.is-active {
            background-color: #C9C86E;
            border-color: #C9C86E;
            color: #FFFFFF;
        }
    </style>
</head>
<body class="min-h-screen bg-[#FAF9F6] text-[#2C3E50] antialiased overflow-x-hidden">
    <div class="min-h-screen lg:h-screen lg:overflow-hidden flex flex-col lg:flex-row">
        {{-- Sidebar Kiri --}}
        <aside class="w-full lg:w-60 lg:h-full lg:overflow-y-auto shrink-0 bg-[#C9C86E] text-white flex flex-col items-center">
            <img
                src="{{ asset('images/Pita.png') }}"
                alt="Pita Hiasan"
                class="w-full h-11 object-cover block shrink-0"
                onerror="this.style.display='none'"
            >

            <div class="w-full px-5 pt-6 pb-6 flex flex-col items-center">
                <a
                    href="{{ route('home') }}"
                    class="w-full text-center text-2xl font-extrabold tracking-tight text-[#364152]"
                >
                    batabutu
                </a>

                <img
                    src="{{ asset('images/Doodle masuk.png') }}"
                    alt="Maskot batabutu"
                    class="w-12 h-12 object-contain mt-3 mb-5 shrink-0"
                    onerror="this.style.display='none'"
                >

                <nav class="flex lg:flex-col items-stretch gap-2 lg:gap-1 w-full" aria-label="Navigasi Anggota">
                    <a
                        href="{{ route('profile.edit') }}"
                        class="dashboard-sidebar-link"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd" d="M11.078 2.25c-.917 0-1.699.663-1.85 1.567L9.05 4.889c-.02.12-.115.26-.297.348a7.493 7.493 0 00-.986.57c-.166.115-.334.126-.45.083L6.3 5.508a1.875 1.875 0 00-2.282.819l-.922 1.597a1.875 1.875 0 00.432 2.385l.84.692c.095.078.17.229.154.43a7.614 7.614 0 000 1.139c.016.2-.059.352-.154.43l-.84.692a1.875 1.875 0 00-.432 2.385l.922 1.597a1.875 1.875 0 002.282.818l1.019-.382c.115-.043.283-.031.45.082.312.214.641.405.985.57.182.088.277.228.297.35l.178 1.071c.151.904.933 1.567 1.85 1.567h1.844c.916 0 1.699-.663 1.85-1.567l.178-1.072c.02-.12.114-.26.297-.349.344-.165.673-.356.985-.57.167-.114.335-.125.45-.082l1.02.382a1.875 1.875 0 002.28-.819l.923-1.597a1.875 1.875 0 00-.432-2.385l-.84-.692c-.095-.078-.17-.229-.154-.43a7.614 7.614 0 000-1.139c.016-.2.059-.352.154-.43l.84-.692c.435-.358.6-.94.432-1.385l-.923-1.597a1.875 1.875 0 00-2.28-.818l-1.019.382c-.115.043-.283.031-.45-.082a7.493 7.493 0 00-.985-.57c-.183-.087-.277-.227-.297-.348l-.179-1.072a1.875 1.875 0 00-1.85-1.567h-1.843zM12 15.75a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z" clip-rule="evenodd" />
                        </svg>
                        <span>Pengaturan</span>
                    </a>

                    <a
                        href="{{ route('home') }}"
                        class="dashboard-sidebar-link"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M11.47 3.841a.75.75 0 011.06 0l8.69 8.69a.75.75 0 101.06-1.061l-8.689-8.69a2.25 2.25 0 00-3.182 0l-8.69 8.69a.75.75 0 001.061 1.06l8.69-8.689z" />
                            <path d="M12 5.432l8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 01-.75-.75v-4.5a.75.75 0 00-.75-.75h-3a.75.75 0 00-.75.75V21a.75.75 0 01-.75.75H5.625a1.875 1.875 0 01-1.875-1.875v-6.198a2.29 2.29 0 00.091-.086L12 5.43z" />
                        </svg>
                        <span>Beranda</span>
                    </a>

                    <a
                        href="{{ route('katalog') }}"
                        class="dashboard-sidebar-link"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M11.25 4.533A9.707 9.707 0 006 3a9.735 9.735 0 00-3.25.555.75.75 0 00-.5.707v14.25a.75.75 0 001 .707A8.237 8.237 0 016 18.75c1.995 0 3.823.707 5.25 1.886V4.533zM12.75 20.636A8.214 8.214 0 0118 18.75c.966 0 1.89.166 2.75.47a.75.75 0 001-.708V4.262a.75.75 0 00-.5-.707A9.735 9.735 0 0018 3a9.707 9.707 0 00-5.25 1.533v16.103z" />
                        </svg>
                        <span>Katalog Buku</span>
                    </a>

                    <a
                        href="{{ route('dashboard') }}"
                        aria-current="page"
                        class="dashboard-sidebar-link is-active"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd" d="M6.32 2.577a49.255 49.255 0 0111.36 0c1.497.174 2.57 1.46 2.57 2.93V21a.75.75 0 01-1.085.67L12 18.089l-7.165 3.583A.75.75 0 013.75 21V5.507c0-1.47 1.073-2.756 2.57-2.93z" clip-rule="evenodd" />
                        </svg>
                        <span>Rak Pinjamanku</span>
                    </a>
                </nav>
            </div>
        </aside>

        {{-- Konten Utama Kanan --}}
        <div class="flex-1 lg:h-full lg:overflow-y-auto bg-white scroll-smooth">
            {{-- Topbar --}}
            <header class="w-full px-6 md:px-12 pt-6 pb-5 border-b border-slate-100 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <a href="{{ route('home') }}" class="text-xl font-extrabold text-[#2C3E50]">
                        batabutu
                    </a>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('katalog') }}" class="px-4 py-1.5 rounded-full bg-[#D9B67C] hover:bg-[#C8A064] text-xs font-semibold text-white transition">
                            Jelajahi Katalog
                        </a>
                        <a href="{{ route('profile.edit') }}" class="px-4 py-1.5 rounded-full border border-slate-200 text-xs font-semibold text-[#2C3E50] hover:bg-slate-50 transition">
                            Profil
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-1.5 rounded-full border border-rose-200 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>

                <div class="flex items-center gap-3.5">
                    <a href="{{ route('profile.edit') }}" class="shrink-0">
                        <img
                            src="{{ asset('images/avatar default.png') }}"
                            alt="Avatar {{ $userName }}"
                            onerror="this.onerror=null; this.src='https://placehold.co/64x64/F8E5C2/2C3E50?text={{ urlencode(substr($userName, 0, 1)) }}';"
                            class="w-11 h-11 rounded-full object-cover border border-[#C8A064]/70"
                        >
                    </a>
                    <div>
                        <h1 class="text-lg sm:text-xl font-bold text-[#2C3E50]">
                            Halo, {{ $userName }}!
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500">
                            Pantau status peminjaman, antrean, dan baca e-book milikmu di sini.
                        </p>
                    </div>
                </div>
            </header>

            <main class="px-6 md:px-12 py-8 space-y-10 max-w-6xl">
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

                @if (! ($anggota ?? null))
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-3.5 text-xs sm:text-sm text-amber-800">
                        Profil keanggotaan Anda belum terdaftar di sistem anggota. Hubungi pustakawan agar akun dapat mengajukan peminjaman buku.
                    </div>
                @endif

                {{-- Ringkasan Status Peminjaman --}}
                <section aria-label="Ringkasan Peminjaman" class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div class="rounded-2xl border border-[#F2D399] bg-[#FAF9F6] p-5 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Menunggu / Antre</p>
                            <p class="text-2xl font-extrabold text-[#C8A064] mt-1">{{ $ringkasan['menunggu'] ?? 0 }}</p>
                        </div>
                        <span class="w-10 h-10 rounded-full bg-[#F7DDA6]/60 text-[#8B6422] flex items-center justify-center font-bold text-sm">
                            ⏳
                        </span>
                    </div>

                    <div class="rounded-2xl border border-[#C9C86E]/60 bg-[#FAF9F6] p-5 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Sedang Dipinjam</p>
                            <p class="text-2xl font-extrabold text-[#6F6E25] mt-1">{{ $ringkasan['dipinjam'] ?? 0 }}</p>
                        </div>
                        <span class="w-10 h-10 rounded-full bg-[#C9C86E]/30 text-[#6F6E25] flex items-center justify-center font-bold text-sm">
                            📖
                        </span>
                    </div>

                    <div class="rounded-2xl border border-emerald-200 bg-[#FAF9F6] p-5 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-500">Sudah Dikembalikan</p>
                            <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $ringkasan['dikembalikan'] ?? 0 }}</p>
                        </div>
                        <span class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-sm">
                            ✓
                        </span>
                    </div>
                </section>

                {{-- Daftar & Riwayat Peminjaman --}}
                <section class="space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <img
                                src="{{ asset('images/doodle-pinjam.png') }}"
                                alt="Maskot Rak Pinjaman"
                                class="w-9 h-9 object-contain shrink-0"
                                onerror="this.style.display='none'"
                            >
                            <h2 class="text-xl font-bold text-[#2C3E50]">
                                Daftar &amp; Riwayat Peminjaman
                            </h2>
                        </div>

                        @if ($riwayatPinjam->isNotEmpty())
                            <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter Status Peminjaman">
                                <button type="button" data-filter-status="all" class="dash-filter-tab is-active">
                                    Semua ({{ $riwayatPinjam->count() }})
                                </button>
                                <button type="button" data-filter-status="dipinjam" class="dash-filter-tab">
                                    Dipinjam ({{ $ringkasan['dipinjam'] ?? 0 }})
                                </button>
                                <button type="button" data-filter-status="menunggu" class="dash-filter-tab">
                                    Menunggu / Antre ({{ $ringkasan['menunggu'] ?? 0 }})
                                </button>
                                <button type="button" data-filter-status="selesai" class="dash-filter-tab">
                                    Riwayat Selesai
                                </button>
                            </div>
                        @endif
                    </div>

                    @if ($riwayatPinjam->isEmpty())
                        <div class="rounded-3xl border border-slate-200/80 bg-[#FAF9F6] p-10 text-center space-y-4">
                            <p class="text-sm font-semibold text-[#2C3E50]">
                                Kamu belum memiliki riwayat peminjaman atau antrean buku.
                            </p>
                            <p class="text-xs text-slate-500 max-w-md mx-auto">
                                Mulai temukan buku favoritmu di katalog dan ajukan peminjaman digital kapan saja.
                            </p>
                            <div class="pt-1">
                                <a
                                    href="{{ route('katalog') }}"
                                    class="inline-flex px-6 py-2.5 rounded-full bg-[#C9C86E] hover:bg-[#b8b75d] text-white text-xs sm:text-sm font-semibold transition"
                                >
                                    Jelajahi Katalog Buku
                                </a>
                            </div>
                        </div>
                    @else
                        <div id="dashboard-loans-list" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($riwayatPinjam as $item)
                                @php
                                    $buku = $item->buku;
                                    $cover = $buku ? ($coverUrls[$buku->id] ?? asset('images/book-3.png')) : asset('images/book-3.png');
                                    $badge = $statusBadge($item->status);
                                    $filterGroup = match ($item->status) {
                                        'dipinjam' => 'dipinjam',
                                        'pending', 'waitlist' => 'menunggu',
                                        default => 'selesai',
                                    };
                                @endphp
                                <article
                                    class="loan-card rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs hover:shadow-md transition flex gap-4"
                                    data-status-group="{{ $filterGroup }}"
                                >
                                    <a
                                        href="{{ route('pinjam.detail', ['id' => $item->id]) }}"
                                        class="w-24 aspect-[2/3] rounded-lg overflow-hidden bg-slate-100 border border-slate-200/70 shrink-0 block"
                                    >
                                        <img
                                            src="{{ $cover }}"
                                            alt="{{ $buku->judul ?? 'Sampul Buku' }}"
                                            onerror="this.onerror=null; this.src='https://placehold.co/240x360/F8E5C2/2C3E50?text=Buku';"
                                            class="w-full h-full object-cover"
                                        >
                                    </a>

                                    <div class="flex-1 min-w-0 flex flex-col justify-between space-y-3">
                                        <div class="space-y-1.5">
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $badge['classes'] }}">
                                                {{ $badge['label'] }}
                                            </span>

                                            <h3 class="text-sm font-bold text-[#2C3E50] line-clamp-1">
                                                <a href="{{ route('pinjam.detail', ['id' => $item->id]) }}" class="hover:text-[#2563EB] transition">
                                                    {{ $buku->judul ?? 'Buku Tidak Tersedia' }}
                                                </a>
                                            </h3>

                                            <p class="text-xs font-medium text-slate-500 line-clamp-1">
                                                {{ $buku->penulis->nama ?? 'Penulis Tidak Diketahui' }}
                                            </p>

                                            <div class="text-[11px] text-slate-500 space-y-0.5 pt-1">
                                                <p>
                                                    Tanggal pinjam/aju:
                                                    <span class="font-semibold text-[#3E4C59]">
                                                        {{ $item->tanggal_pinjam ? $item->tanggal_pinjam->format('d/m/Y') : '-' }}
                                                    </span>
                                                </p>
                                                <p>
                                                    Jatuh tempo:
                                                    <span class="font-semibold text-[#3E4C59]">
                                                        {{ $item->tanggal_kembali_rencana ? $item->tanggal_kembali_rencana->format('d/m/Y') : '-' }}
                                                    </span>
                                                </p>
                                                @if ($item->tanggal_dikembalikan)
                                                    <p>
                                                        Dikembalikan:
                                                        <span class="font-semibold text-emerald-700">
                                                            {{ $item->tanggal_dikembalikan->format('d/m/Y') }}
                                                        </span>
                                                    </p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2 pt-1">
                                            <a
                                                href="{{ route('pinjam.detail', ['id' => $item->id]) }}"
                                                class="px-3.5 py-1.5 rounded-full border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition"
                                            >
                                                Detail
                                            </a>

                                            @if ($item->status === 'dipinjam' && $buku)
                                                <a
                                                    href="{{ route('buku.baca', ['id' => $buku->id]) }}"
                                                    class="px-4 py-1.5 rounded-full bg-[#B9DFEC] hover:bg-[#A6D4E4] text-white text-xs font-semibold transition"
                                                >
                                                    Baca E-Book
                                                </a>

                                                <form
                                                    method="POST"
                                                    action="{{ route('pinjam.earlyReturn', ['id' => $item->id]) }}"
                                                    onsubmit="return confirm('Kembalikan akses buku ini lebih awal?');"
                                                >
                                                    @csrf
                                                    <button
                                                        type="submit"
                                                        class="px-3.5 py-1.5 rounded-full border border-[#C96A5B] text-[#C96A5B] hover:bg-rose-50 text-xs font-semibold transition cursor-pointer"
                                                    >
                                                        Kembalikan Awal
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <p id="dashboard-filter-empty" class="hidden text-center text-sm text-slate-400 py-6">
                            Tidak ada daftar peminjaman pada kategori ini.
                        </p>

                        <script>
                            document.addEventListener('DOMContentLoaded', () => {
                                const filterTabs = Array.from(document.querySelectorAll('.dash-filter-tab'));
                                const loanCards = Array.from(document.querySelectorAll('.loan-card'));
                                const emptyEl = document.getElementById('dashboard-filter-empty');

                                filterTabs.forEach((tab) => {
                                    tab.addEventListener('click', () => {
                                        const target = tab.dataset.filterStatus;
                                        filterTabs.forEach((btn) => btn.classList.remove('is-active'));
                                        tab.classList.add('is-active');

                                        let visible = 0;
                                        loanCards.forEach((card) => {
                                            const show = target === 'all' || card.dataset.statusGroup === target;
                                            card.classList.toggle('hidden', !show);
                                            if (show) visible++;
                                        });

                                        emptyEl?.classList.toggle('hidden', visible > 0);
                                    });
                                });
                            });
                        </script>
                    @endif
                </section>
            </main>
        </div>
    </div>
</body>
</html>
