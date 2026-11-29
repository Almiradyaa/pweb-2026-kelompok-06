@php
    $userName = $userName ?? (auth()->user()->name ?? 'Pengunjung');

    $tagStyle = function (string $label): string {
        return match (mb_strtolower(trim($label))) {
            'baru', 'baru tiba' => 'text-[#F2BE85]',
            'anak' => 'text-[#C9C86E]',
            'fiksi' => 'text-[#8FD3EC]',
            'non-fiksi', 'non-fiks' => 'text-[#64748B]',
            default => 'text-slate-400',
        };
    };

    $booksMaster = $booksMaster ?? [];
    $catalogBooks = $catalogBooks ?? array_values($booksMaster);
    $borrowedBooks = $borrowedBooks ?? [];
    $queuedBooks = $queuedBooks ?? [];
    $historyBooks = $historyBooks ?? [];
    $searchQuery = $searchQuery ?? (string) request('q', '');

    $filterChips = ['Baru', 'Anak', 'Fiksi', 'Non-fiksi'];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>batabutu — Katalog Buku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --batabutu-accent: #C9C86E;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        .catalog-sidebar-link {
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

        .catalog-sidebar-link:last-child {
            border-bottom: none;
        }

        .catalog-sidebar-link svg {
            width: 1.15rem;
            height: 1.15rem;
            flex-shrink: 0;
            fill: currentColor;
        }

        .catalog-sidebar-link:hover,
        .catalog-sidebar-link:focus-visible {
            color: #FFFFFF;
            background-color: rgba(255, 255, 255, 0.28);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .catalog-sidebar-link:active,
        .catalog-sidebar-link.is-active {
            color: #2563EB;
            background-color: rgba(255, 255, 255, 0.34);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .catalog-chip {
            padding: 0.38rem 1.15rem;
            border-radius: 9999px;
            border: 1px solid transparent;
            background-color: #FFFFFF;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .catalog-chip[data-chip="Baru"] {
            border-color: #F4CFA0;
            color: #F2BE85;
        }

        .catalog-chip[data-chip="Baru"].is-active {
            background-color: #F2A65A;
            border-color: #F2A65A;
            color: #FFFFFF;
        }

        .catalog-chip[data-chip="Anak"] {
            border-color: #D9D68A;
            color: #C9C86E;
        }

        .catalog-chip[data-chip="Anak"].is-active {
            background-color: var(--batabutu-accent);
            border-color: var(--batabutu-accent);
            color: #FFFFFF;
        }

        .catalog-chip[data-chip="Fiksi"] {
            border-color: #BAE3F0;
            color: #7CC5DF;
        }

        .catalog-chip[data-chip="Fiksi"].is-active {
            background-color: #8FD3EC;
            border-color: #8FD3EC;
            color: #FFFFFF;
        }

        .catalog-chip[data-chip="Non-fiksi"] {
            border-color: #4A5568;
            color: #334155;
        }

        .catalog-chip[data-chip="Non-fiksi"].is-active {
            background-color: #465362;
            border-color: #465362;
            color: #FFFFFF;
        }

        .status-chip {
            padding: 0.38rem 1rem;
            border-radius: 9999px;
            border: 1px solid #CBD5E1;
            background-color: #FFFFFF;
            color: #475569;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .status-chip.is-active {
            background-color: #3E4C59;
            border-color: #3E4C59;
            color: #FFFFFF;
        }
    </style>
</head>
<body class="min-h-screen bg-[#FAF9F6] text-[#2C3E50] antialiased overflow-x-hidden">
    <div class="min-h-screen lg:h-screen lg:overflow-hidden flex flex-col lg:flex-row">
        {{-- Sidebar Kiri (tetap diam di desktop, hanya area kanan yang scroll) --}}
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
                    alt="Maskot Masuk"
                    class="w-12 h-12 object-contain mt-3 mb-5 shrink-0"
                    onerror="this.style.display='none'"
                >

                <nav id="catalog-sidebar-nav" class="flex lg:flex-col items-stretch gap-2 lg:gap-1 w-full" aria-label="Navigasi Katalog">
                    @auth
                        <a
                            href="{{ route('profile.edit') }}"
                            data-nav-key="pengaturan"
                            class="catalog-sidebar-link"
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
                            class="catalog-sidebar-link"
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
                        class="catalog-sidebar-link"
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
                        aria-current="page"
                        class="catalog-sidebar-link is-active"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M11.25 4.533A9.707 9.707 0 006 3a9.735 9.735 0 00-3.25.555.75.75 0 00-.5.707v14.25a.75.75 0 001 .707A8.237 8.237 0 016 18.75c1.995 0 3.823.707 5.25 1.886V4.533zM12.75 20.636A8.214 8.214 0 0118 18.75c.966 0 1.89.166 2.75.47a.75.75 0 001-.708V4.262a.75.75 0 00-.5-.707A9.735 9.735 0 0018 3a9.707 9.707 0 00-5.25 1.533v16.103z" />
                        </svg>
                        <span>Katalog Buku</span>
                    </a>

                    <a
                        href="{{ auth()->check() ? (auth()->user()->isPustakawan() ? route('pustakawan.dashboard') : route('dashboard')) : '#pinjam-buku' }}"
                        data-nav-key="pinjam"
                        class="catalog-sidebar-link"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd" d="M6.32 2.577a49.255 49.255 0 0111.36 0c1.497.174 2.57 1.46 2.57 2.93V21a.75.75 0 01-1.085.67L12 18.089l-7.165 3.583A.75.75 0 013.75 21V5.507c0-1.47 1.073-2.756 2.57-2.93z" clip-rule="evenodd" />
                        </svg>
                        <span>@auth Dashboard @else Pinjam Buku @endauth</span>
                    </a>
                </nav>
            </div>
        </aside>

        {{-- Konten Utama Kanan (bagian putih ini yang melakukan scroll) --}}
        <div class="flex-1 lg:h-full lg:overflow-y-auto bg-white scroll-smooth">
            {{-- Topbar & Sapaan Pengguna --}}
            <header class="w-full px-6 md:px-12 pt-6 pb-5 border-b border-slate-100 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <a href="{{ route('home') }}" class="text-xl font-extrabold text-[#2C3E50]">
                        batabutu
                    </a>

                    <div class="flex items-center gap-3">
                        @guest
                            <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-full border border-[#C8A064] text-xs font-semibold text-[#C8A064] hover:bg-[#FAF9F6] transition">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="px-4 py-1.5 rounded-full bg-[#D9B67C] hover:bg-[#C8A064] text-xs font-semibold text-white transition">
                                Daftar
                            </a>
                        @else
                            <a href="{{ auth()->user()->isPustakawan() ? route('pustakawan.dashboard') : route('dashboard') }}" class="px-4 py-1.5 rounded-full bg-[#C9C86E] hover:bg-[#b8b75d] text-xs font-semibold text-white transition">
                                Dashboard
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
                        @endguest
                    </div>
                </div>

                <div class="flex items-center gap-3.5">
                    <a href="{{ auth()->check() ? route('profile.edit') : route('login') }}" class="shrink-0">
                        <img
                            src="{{ asset('images/avatar default.png') }}"
                            alt="Avatar {{ $userName }}"
                            onerror="this.onerror=null; this.src='https://placehold.co/64x64/F8E5C2/2C3E50?text={{ urlencode(substr($userName, 0, 1)) }}';"
                            class="w-11 h-11 rounded-full object-cover border border-[#C8A064]/70"
                        >
                    </a>
                    <h1 class="text-lg sm:text-xl font-bold text-[#2C3E50]">
                        Halo, {{ $userName }}! Mau batabutu apa hari ini?
                    </h1>
                </div>
            </header>

            <main class="px-6 md:px-12 py-10 space-y-20 max-w-6xl">
                {{-- Katalog Buku --}}
                <section id="katalog-buku" class="space-y-8">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <img
                                src="{{ asset('images/doodle-katalog.png') }}"
                                alt="Maskot Katalog"
                                class="w-10 h-10 object-contain shrink-0"
                                onerror="this.style.display='none'"
                            >
                            <h2 class="text-xl sm:text-2xl font-bold text-[#2C3E50]">
                                Katalog Buku
                            </h2>
                            @if ($searchQuery !== '')
                                <a href="{{ route('katalog') }}" class="text-xs font-semibold text-[#C8A064] hover:underline ml-2">
                                    Reset pencarian ({{ $searchQuery }})
                                </a>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <form action="{{ route('katalog') }}" method="GET" class="relative flex items-center">
                                <span class="pointer-events-none absolute left-3.5 text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </span>
                                <input
                                    id="catalog-search-input"
                                    type="text"
                                    name="q"
                                    value="{{ $searchQuery }}"
                                    placeholder="Cari judul / penulis"
                                    class="pl-9 pr-4 py-2 rounded-full bg-[#EFEFF1] text-xs sm:text-sm text-[#2C3E50] placeholder:text-[#8E95A0] focus:bg-white focus:ring-2 focus:ring-[#C9C86E]/50 focus:outline-none w-44 sm:w-52"
                                >
                            </form>

                            @foreach ($filterChips as $chip)
                                <button
                                    type="button"
                                    data-chip="{{ $chip }}"
                                    class="catalog-chip"
                                >
                                    {{ $chip }}
                                </button>
                            @endforeach

                            <button
                                type="button"
                                data-status-chip="tersedia"
                                class="status-chip"
                            >
                                Tersedia
                            </button>
                            <button
                                type="button"
                                data-status-chip="habis"
                                class="status-chip"
                            >
                                Antre / Habis
                            </button>
                        </div>
                    </div>

                    <div id="catalog-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-x-8 gap-y-10 md:pl-4">
                        @forelse ($catalogBooks as $book)
                            @php
                                $bookCats = $book['categories'] ?? (isset($book['category']) ? [$book['category']] : []);
                                $isNew = $book['is_new'] ?? false;
                                $allTags = collect($isNew ? ['Baru'] : [])->concat($bookCats)->values();
                                $filterTokens = collect($bookCats)
                                    ->when($isNew, fn ($c) => $c->push('Baru'))
                                    ->map(fn ($v) => mb_strtolower(trim($v)))
                                    ->implode('|');
                                $stockCount = (int) ($book['stock'] ?? 0);
                                $stockStatus = $stockCount > 0 ? 'tersedia' : 'habis';
                                $detailUrl = $book['url'] ?? (isset($book['id']) ? route('buku.detail.view', ['id' => $book['id']]) : route('katalog'));
                            @endphp
                            <article
                                class="catalog-item group flex flex-col items-center text-center"
                                data-categories="{{ $filterTokens }}"
                                data-status="{{ $stockStatus }}"
                                data-search="{{ mb_strtolower($book['title'] . ' ' . $book['author'] . ' ' . implode(' ', $bookCats) . ' ' . ($book['release_year'] ?? '')) }}"
                            >
                                <a href="{{ $detailUrl }}" class="relative w-44 sm:w-48 aspect-[3/4] rounded-xl overflow-hidden bg-slate-100 border border-slate-200/80 shadow-xs group-hover:shadow-md mb-3 block transition">
                                    <img
                                        src="{{ asset($book['cover']) }}"
                                        alt="{{ $book['title'] }}"
                                        onerror="this.onerror=null; this.src='https://placehold.co/300x400/F8E5C2/2C3E50?text={{ urlencode($book['title']) }}';"
                                        class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-200"
                                    >
                                    <span
                                        class="absolute bottom-3 right-3 w-7 h-7 rounded-full text-white text-xs font-bold flex items-center justify-center shadow-xs {{ $stockCount > 0 ? 'bg-[#C9C86E]' : 'bg-[#C96A5B]' }}"
                                        title="{{ $stockCount > 0 ? 'Tersedia (' . $stockCount . ')' : 'Stok habis — Antre' }}"
                                    >
                                        {{ $stockCount }}
                                    </span>
                                </a>

                                <a href="{{ $detailUrl }}" class="text-sm font-bold text-[#334155] hover:text-[#2563EB] line-clamp-1 transition">
                                    {{ $book['title'] }}
                                </a>
                                <p class="text-xs font-semibold text-slate-600 line-clamp-1 mt-0.5">
                                    {{ $book['author'] }}
                                </p>

                                <div class="flex flex-wrap items-center justify-center text-xs font-semibold mt-1">
                                    @foreach ($allTags as $idx => $tag)
                                        @if ($idx > 0)
                                            <span class="text-slate-400 mx-1">&middot;</span>
                                        @endif
                                        <span class="{{ $tagStyle($tag) }}">{{ $tag }}</span>
                                    @endforeach
                                    <span class="text-slate-400 mx-1">&middot;</span>
                                    <span class="text-slate-400">{{ $book['release_year'] ?? '-' }}</span>
                                </div>
                            </article>
                        @empty
                            <p class="col-span-full text-center text-sm text-slate-400 py-8">
                                Belum ada buku yang ditemukan di katalog.
                            </p>
                        @endforelse
                    </div>

                    <p id="catalog-empty-state" class="hidden text-center text-sm text-slate-400 py-6">
                        Tidak ada buku yang cocok dengan filter atau pencarian tersebut.
                    </p>
                </section>

                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        const filterButtons = Array.from(document.querySelectorAll('.catalog-chip'));
                        const statusButtons = Array.from(document.querySelectorAll('.status-chip'));
                        const catalogItems = Array.from(document.querySelectorAll('.catalog-item'));
                        const searchInput = document.getElementById('catalog-search-input');
                        const emptyState = document.getElementById('catalog-empty-state');

                        let activeFilter = null;
                        let activeStatus = null;

                        function applyCatalogFilter() {
                            const keyword = (searchInput?.value || '').trim().toLowerCase();
                            let visibleCount = 0;

                            catalogItems.forEach((item) => {
                                const categories = (item.dataset.categories || '').split('|').filter(Boolean);
                                const itemStatus = item.dataset.status || '';
                                const searchable = item.dataset.search || '';

                                const matchesCategory = !activeFilter || categories.includes(activeFilter.toLowerCase());
                                const matchesStatus = !activeStatus || itemStatus === activeStatus;
                                const matchesSearch = !keyword || searchable.includes(keyword);

                                const shouldShow = matchesCategory && matchesStatus && matchesSearch;
                                item.classList.toggle('hidden', !shouldShow);
                                if (shouldShow) visibleCount++;
                            });

                            if (emptyState && catalogItems.length > 0) {
                                emptyState.classList.toggle('hidden', visibleCount > 0);
                            }
                        }

                        filterButtons.forEach((btn) => {
                            btn.addEventListener('click', () => {
                                const clicked = btn.dataset.chip;
                                if (activeFilter === clicked) {
                                    activeFilter = null;
                                    btn.classList.remove('is-active');
                                } else {
                                    activeFilter = clicked;
                                    filterButtons.forEach((c) => c.classList.remove('is-active'));
                                    btn.classList.add('is-active');
                                }
                                applyCatalogFilter();
                            });
                        });

                        statusButtons.forEach((btn) => {
                            btn.addEventListener('click', () => {
                                const clicked = btn.dataset.statusChip;
                                if (activeStatus === clicked) {
                                    activeStatus = null;
                                    btn.classList.remove('is-active');
                                } else {
                                    activeStatus = clicked;
                                    statusButtons.forEach((c) => c.classList.remove('is-active'));
                                    btn.classList.add('is-active');
                                }
                                applyCatalogFilter();
                            });
                        });

                        searchInput?.addEventListener('input', applyCatalogFilter);

                        const navLinks = Array.from(document.querySelectorAll('#catalog-sidebar-nav .catalog-sidebar-link'));
                        navLinks.forEach((link) => {
                            link.addEventListener('pointerdown', () => {
                                navLinks.forEach((item) => item.classList.remove('is-active'));
                                link.classList.add('is-active');
                            });
                        });
                    });
                </script>

                {{-- Pinjam Buku --}}
                <section id="pinjam-buku" class="pt-4 pb-16 space-y-8">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <img
                                src="{{ asset('images/doodle-pinjam.png') }}"
                                alt="Maskot Pinjam Buku"
                                class="w-10 h-10 object-contain shrink-0"
                                onerror="this.style.display='none'"
                            >
                            <h2 class="text-xl sm:text-2xl font-bold text-[#2C3E50]">
                                Pinjam Buku
                            </h2>
                        </div>

                        @auth
                            <div class="relative flex items-center gap-2" role="tablist" aria-label="Filter Pinjam Buku">
                                <button
                                    type="button"
                                    data-loan-tab="borrowed"
                                    class="loan-tab-btn px-4 py-1.5 rounded-full bg-[#C9C86E] text-white text-xs sm:text-sm font-semibold transition cursor-pointer"
                                >
                                    Dipinjam ({{ count($borrowedBooks) }})
                                </button>
                                <button
                                    type="button"
                                    data-loan-tab="queued"
                                    class="loan-tab-btn px-4 py-1.5 rounded-full border border-[#F2D399] bg-white text-[#E5B567] hover:bg-[#FAF9F6] text-xs sm:text-sm font-medium transition cursor-pointer"
                                >
                                    Antre ({{ count($queuedBooks) }})
                                </button>

                                <div id="history-dropdown-wrapper" class="relative">
                                    <button
                                        id="history-dropdown-btn"
                                        type="button"
                                        data-loan-tab="history"
                                        aria-expanded="false"
                                        aria-haspopup="menu"
                                        class="loan-tab-btn inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full border border-slate-300 bg-white text-slate-600 hover:bg-slate-50 text-xs sm:text-sm font-medium transition cursor-pointer"
                                    >
                                        <span id="history-tab-label">Histori</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 transition-transform duration-150" id="history-chevron-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>

                                    <div
                                        id="history-dropdown-menu"
                                        role="menu"
                                        aria-label="Filter rentang waktu histori"
                                        class="hidden absolute right-0 mt-2 w-48 rounded-2xl bg-white border border-slate-100 shadow-[0_12px_28px_rgba(44,62,80,0.14)] py-2 z-30 text-xs sm:text-sm text-[#3E4C59]"
                                    >
                                        <button
                                            type="button"
                                            role="menuitemradio"
                                            aria-checked="true"
                                            data-history-period="all"
                                            class="history-period-option is-selected w-full text-left px-4 py-2.5 bg-[#4C525A] text-white font-medium transition cursor-pointer"
                                        >
                                            Sejak awal
                                        </button>
                                        <button
                                            type="button"
                                            role="menuitemradio"
                                            aria-checked="false"
                                            data-history-period="6m"
                                            class="history-period-option w-full text-left px-4 py-2.5 transition cursor-pointer hover:bg-slate-100"
                                        >
                                            6 bulan terakhir
                                        </button>
                                        <button
                                            type="button"
                                            role="menuitemradio"
                                            aria-checked="false"
                                            data-history-period="3m"
                                            class="history-period-option w-full text-left px-4 py-2.5 transition cursor-pointer hover:bg-slate-100"
                                        >
                                            3 bulan terakhir
                                        </button>
                                        <button
                                            type="button"
                                            role="menuitemradio"
                                            aria-checked="false"
                                            data-history-period="1m"
                                            class="history-period-option w-full text-left px-4 py-2.5 transition cursor-pointer hover:bg-slate-100"
                                        >
                                            Bulan ini
                                        </button>
                                        <button
                                            type="button"
                                            role="menuitemradio"
                                            aria-checked="false"
                                            data-history-period="1w"
                                            class="history-period-option w-full text-left px-4 py-2.5 transition cursor-pointer hover:bg-slate-100"
                                        >
                                            Minggu ini
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endauth
                    </div>

                    @guest
                        <div class="rounded-2xl border border-slate-100 bg-[#FAF9F6] p-8 text-center space-y-4">
                            <p class="text-sm text-slate-600">
                                Silakan masuk atau daftar sebagai anggota untuk meminjam buku dan memantau antreanmu.
                            </p>
                            <div class="flex flex-wrap items-center justify-center gap-3">
                                <a href="{{ route('login') }}" class="px-6 py-2.5 rounded-full bg-[#D9B67C] hover:bg-[#C8A064] text-white text-xs sm:text-sm font-semibold transition">
                                    Masuk
                                </a>
                                <a href="{{ route('register') }}" class="px-6 py-2.5 rounded-full border border-[#C8A064] text-[#C8A064] hover:bg-white text-xs sm:text-sm font-semibold transition">
                                    Daftar Akun
                                </a>
                            </div>
                        </div>
                    @else
                        {{-- Panel 1: Dipinjam --}}
                        <div data-loan-panel="borrowed" class="loan-panel grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-x-7 gap-y-10 items-start">
                            @foreach ($borrowedBooks as $borrowed)
                                <article class="group flex flex-col">
                                    <a href="{{ $borrowed['detail_url'] }}" class="aspect-[3/4] w-full rounded-xl overflow-hidden bg-slate-100 border border-slate-200/80 shadow-xs group-hover:shadow-md transition duration-200 mb-3.5 block">
                                        <img
                                            src="{{ asset($borrowed['cover']) }}"
                                            alt="{{ $borrowed['title'] }}"
                                            onerror="this.onerror=null; this.src='https://placehold.co/300x400/F8E5C2/2C3E50?text={{ urlencode($borrowed['title']) }}';"
                                            class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-200"
                                        >
                                    </a>
                                    <a href="{{ $borrowed['detail_url'] }}" class="text-sm font-bold text-[#334155] hover:text-[#2563EB] line-clamp-1 transition">
                                        {{ $borrowed['title'] }}
                                    </a>
                                    <p class="text-xs font-semibold text-slate-600 line-clamp-1 mt-1">
                                        {{ $borrowed['author'] }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Dipinjam: {{ $borrowed['borrowed_at'] }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Berlaku hingga: {{ $borrowed['valid_until'] }}
                                    </p>
                                    <div class="mt-2.5 flex items-center gap-2">
                                        <a href="{{ $borrowed['read_url'] }}" class="px-3.5 py-1 rounded-full bg-[#B9DFEC] hover:bg-[#A6D4E4] text-white text-xs font-semibold transition">
                                            Baca
                                        </a>
                                        <a href="{{ $borrowed['detail_url'] }}" class="px-3.5 py-1 rounded-full border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
                                            Detail
                                        </a>
                                    </div>
                                </article>
                            @endforeach

                            {{-- Kartu Tambah Buku --}}
                            <a
                                href="#katalog-buku"
                                class="aspect-[3/4] w-full rounded-xl border border-slate-300 bg-white hover:bg-[#FAF9F6] transition flex flex-col items-center justify-center gap-2 text-slate-400 hover:text-[#2C3E50]"
                            >
                                <span class="text-2xl leading-none font-light">+</span>
                                <span class="text-xs font-medium">Tambah buku</span>
                            </a>
                        </div>

                        {{-- Panel 2: Antre --}}
                        <div data-loan-panel="queued" class="loan-panel hidden grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-x-7 gap-y-10 items-start">
                            @forelse ($queuedBooks as $queued)
                                <article class="group flex flex-col">
                                    <a href="{{ $queued['detail_url'] }}" class="aspect-[3/4] w-full rounded-xl overflow-hidden bg-slate-100 border border-slate-200/80 shadow-xs group-hover:shadow-md transition duration-200 mb-3.5 block">
                                        <img
                                            src="{{ asset($queued['cover']) }}"
                                            alt="{{ $queued['title'] }}"
                                            onerror="this.onerror=null; this.src='https://placehold.co/300x400/F8E5C2/2C3E50?text={{ urlencode($queued['title']) }}';"
                                            class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-200"
                                        >
                                    </a>
                                    <a href="{{ $queued['detail_url'] }}" class="text-sm font-bold text-[#334155] hover:text-[#2563EB] line-clamp-1 transition">
                                        {{ $queued['title'] }}
                                    </a>
                                    <p class="text-xs font-semibold text-slate-600 line-clamp-1 mt-1">
                                        {{ $queued['author'] }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $queued['status_text'] ?? 'Sedang mengantre.' }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Estimasi tersedia: {{ $queued['available_at'] }}
                                    </p>
                                </article>
                            @empty
                                <p class="col-span-full text-sm text-slate-400 py-4">
                                    Belum ada buku dalam antrean atau menunggu persetujuan.
                                </p>
                            @endforelse
                        </div>

                        {{-- Panel 3: Histori --}}
                        <div data-loan-panel="history" class="loan-panel hidden grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-x-7 gap-y-10 items-start">
                            @forelse ($historyBooks as $item)
                                <article
                                    class="history-loan-item group flex flex-col"
                                    data-period="{{ $item['periode'] ?? 'all' }}"
                                    data-date="{{ $item['borrowed_at_iso'] ?? '' }}"
                                >
                                    <a href="{{ $item['detail_url'] }}" class="aspect-[3/4] w-full rounded-xl overflow-hidden bg-slate-100 border border-slate-200/80 shadow-xs group-hover:shadow-md transition duration-200 mb-3.5 block">
                                        <img
                                            src="{{ asset($item['cover']) }}"
                                            alt="{{ $item['title'] }}"
                                            onerror="this.onerror=null; this.src='https://placehold.co/300x400/F8E5C2/2C3E50?text={{ urlencode($item['title']) }}';"
                                            class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-200"
                                        >
                                    </a>
                                    <a href="{{ $item['detail_url'] }}" class="text-sm font-bold text-[#334155] hover:text-[#2563EB] line-clamp-1 transition">
                                        {{ $item['title'] }}
                                    </a>
                                    <p class="text-xs font-semibold text-slate-600 line-clamp-1 mt-1">
                                        {{ $item['author'] }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Status: {{ ucfirst($item['status']) }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Dipinjam: {{ $item['borrowed_at'] }}
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Dikembalikan: {{ $item['returned_at'] ?? '-' }}
                                    </p>
                                </article>
                            @empty
                                <p class="col-span-full text-sm text-slate-400 py-4">
                                    Belum ada riwayat peminjaman buku.
                                </p>
                            @endforelse

                            <p id="history-filter-empty" class="hidden col-span-full text-sm text-slate-400 py-4">
                                Tidak ada riwayat peminjaman pada rentang waktu ini.
                            </p>
                        </div>
                    @endguest
                </section>

                @auth
                    <script>
                        document.addEventListener('DOMContentLoaded', () => {
                            const loanTabs = document.querySelectorAll('.loan-tab-btn');
                            const loanPanels = document.querySelectorAll('.loan-panel');
                            const historyWrapper = document.getElementById('history-dropdown-wrapper');
                            const historyBtn = document.getElementById('history-dropdown-btn');
                            const historyMenu = document.getElementById('history-dropdown-menu');
                            const historyChevron = document.getElementById('history-chevron-icon');
                            const historyOptions = document.querySelectorAll('.history-period-option');
                            const historyItems = Array.from(document.querySelectorAll('.history-loan-item'));
                            const historyFilterEmpty = document.getElementById('history-filter-empty');

                            let isHistoryMenuOpen = false;
                            let selectedHistoryPeriod = 'all';

                            const activeLoanClasses = {
                                borrowed: ['bg-[#C9C86E]', 'text-white', 'font-semibold', 'border-transparent'],
                                queued: ['bg-[#F7DDA6]', 'text-white', 'font-semibold', 'border-transparent'],
                                history: ['bg-[#6E7278]', 'text-white', 'font-semibold', 'border-transparent'],
                            };

                            const inactiveLoanClasses = {
                                borrowed: ['bg-white', 'text-[#2C3E50]', 'font-medium', 'border', 'border-slate-200'],
                                queued: ['bg-white', 'text-[#E5B567]', 'font-medium', 'border', 'border-[#F2D399]'],
                                history: ['bg-white', 'text-slate-600', 'font-medium', 'border', 'border-slate-300'],
                            };

                            const allLoanStyleClasses = [
                                'bg-[#C9C86E]', 'bg-[#F7DDA6]', 'bg-[#6E7278]', 'bg-white',
                                'text-white', 'text-[#2C3E50]', 'text-[#E5B567]', 'text-slate-600',
                                'font-semibold', 'font-medium',
                                'border', 'border-transparent', 'border-slate-200', 'border-[#F2D399]', 'border-slate-300'
                            ];

                            function setHistoryMenuOpen(open) {
                                isHistoryMenuOpen = open;
                                if (!historyMenu || !historyBtn) return;
                                historyMenu.classList.toggle('hidden', !open);
                                historyBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                                historyChevron?.classList.toggle('rotate-180', open);
                            }

                            function applyHistoryPeriodFilter() {
                                if (historyItems.length === 0) return;

                                const now = new Date();
                                let cutoffDays = null;
                                if (selectedHistoryPeriod === '1w') cutoffDays = 7;
                                else if (selectedHistoryPeriod === '1m') cutoffDays = 30;
                                else if (selectedHistoryPeriod === '3m') cutoffDays = 90;
                                else if (selectedHistoryPeriod === '6m') cutoffDays = 180;

                                let visibleCount = 0;
                                historyItems.forEach((item) => {
                                    let show = true;
                                    if (cutoffDays !== null && item.dataset.date) {
                                        const itemDate = new Date(item.dataset.date);
                                        const diffDays = (now - itemDate) / (1000 * 60 * 60 * 24);
                                        show = !Number.isNaN(diffDays) && diffDays <= cutoffDays;
                                    }
                                    item.classList.toggle('hidden', !show);
                                    if (show) visibleCount++;
                                });

                                historyFilterEmpty?.classList.toggle('hidden', visibleCount > 0);
                            }

                            function syncHistoryOptionStyles() {
                                historyOptions.forEach((opt) => {
                                    const isSelected = opt.dataset.historyPeriod === selectedHistoryPeriod;
                                    opt.setAttribute('aria-checked', isSelected ? 'true' : 'false');
                                    opt.classList.toggle('is-selected', isSelected);
                                    opt.classList.toggle('bg-[#4C525A]', isSelected);
                                    opt.classList.toggle('text-white', isSelected);
                                    opt.classList.toggle('font-medium', isSelected);
                                    opt.classList.toggle('hover:bg-slate-100', !isSelected);
                                });
                            }

                            function activateLoanTab(targetTab, { toggleHistoryDropdown = false } = {}) {
                                loanTabs.forEach((btn) => {
                                    const key = btn.dataset.loanTab;
                                    btn.classList.remove(...allLoanStyleClasses);
                                    const stateClasses = key === targetTab ? activeLoanClasses[key] : inactiveLoanClasses[key];
                                    if (stateClasses) {
                                        btn.classList.add(...stateClasses);
                                    }
                                });

                                loanPanels.forEach((panel) => {
                                    const isMatch = panel.dataset.loanPanel === targetTab;
                                    panel.classList.toggle('hidden', !isMatch);
                                    panel.classList.toggle('grid', isMatch);
                                });

                                if (targetTab === 'history') {
                                    applyHistoryPeriodFilter();
                                    if (toggleHistoryDropdown) {
                                        setHistoryMenuOpen(!isHistoryMenuOpen);
                                    }
                                } else {
                                    setHistoryMenuOpen(false);
                                }
                            }

                            loanTabs.forEach((btn) => {
                                btn.addEventListener('click', () => {
                                    const tab = btn.dataset.loanTab;
                                    activateLoanTab(tab, { toggleHistoryDropdown: tab === 'history' });
                                });
                            });

                            historyOptions.forEach((opt) => {
                                opt.addEventListener('click', (e) => {
                                    e.stopPropagation();
                                    selectedHistoryPeriod = opt.dataset.historyPeriod || 'all';
                                    syncHistoryOptionStyles();
                                    activateLoanTab('history', { toggleHistoryDropdown: false });
                                    setHistoryMenuOpen(false);
                                });
                            });

                            document.addEventListener('click', (e) => {
                                if (isHistoryMenuOpen && historyWrapper && !historyWrapper.contains(e.target)) {
                                    setHistoryMenuOpen(false);
                                }
                            });

                            document.addEventListener('keydown', (e) => {
                                if (e.key === 'Escape' && isHistoryMenuOpen) {
                                    setHistoryMenuOpen(false);
                                }
                            });
                        });
                    </script>
                @endauth
            </main>
        </div>
    </div>
</body>
</html>
