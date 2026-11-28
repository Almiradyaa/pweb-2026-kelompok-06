@php
    $adminName = $adminName ?? 'Admin007';
    $activeNav = $activeNav ?? 'dashboard';
    $backUrl = $backUrl ?? url('/preview-pustakawan-dashboard');
    $tambahBukuUrl = $tambahBukuUrl ?? url('/preview-pustakawan-tambah-buku');
    $editBukuBaseUrl = $editBukuBaseUrl ?? url('/preview-pustakawan-edit-buku');
    $pengaturanUrl = $pengaturanUrl ?? url('/preview-pustakawan-pengaturan');
    $dashboardUrl = $dashboardUrl ?? url('/preview-pustakawan-dashboard');
    $pinjamBukuUrl = $pinjamBukuUrl ?? url('/preview-pustakawan-pinjam-buku');
    $aktivitasUrl = $aktivitasUrl ?? url('/preview-pustakawan-aktivitas');

    $defaultQuery = $defaultQuery ?? 'Jane Austen';
    $defaultFilter = $defaultFilter ?? 'Fiksi';

    $bukuItems = $bukuItems ?? [
        [
            'judul' => 'Persuasion',
            'penulis' => 'Jane Austen',
            'tags' => ['Baru', 'Fiksi'],
            'stok' => 4,
            'cover' => 'images/book-5.png',
            'url' => $editBukuBaseUrl,
        ],
        [
            'judul' => 'Sense and Sensibility',
            'penulis' => 'Jane Austen',
            'tags' => ['Baru', 'Fiksi'],
            'stok' => 3,
            'cover' => 'images/book-3.png',
            'url' => $editBukuBaseUrl,
        ],
        [
            'judul' => 'Beautiful Boy',
            'penulis' => 'David Sheff',
            'tags' => ['Baru', 'Non-fiksi'],
            'stok' => 2,
            'cover' => 'images/book-4.png',
            'url' => $editBukuBaseUrl,
        ],
    ];

    $filterChips = ['Baru', 'Anak', 'Fiksi', 'Non-fiksi'];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>batabutu — Kelola Buku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --pustakawan-accent: #C9C86E;
            --pustakawan-accent-border: #D9D68A;
        }

        .pustakawan-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
            background-color: #FFFFFF;
            color: #2C3E50;
            overflow-x: hidden;
            font-family: 'Poppins', sans-serif;
        }

        .pustakawan-sidebar {
            width: 13.5rem;
            flex-shrink: 0;
            background-color: var(--pustakawan-accent);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .pustakawan-sidebar-ribbon {
            width: 100%;
            height: 2.75rem;
            object-fit: cover;
            display: block;
        }

        .pustakawan-brand {
            margin: 1.5rem 0 0.25rem;
            font-size: 1.75rem;
            font-weight: 800;
            color: #364152;
            letter-spacing: -0.02em;
        }

        .pustakawan-admin-label {
            margin: 0 0 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: #364152;
        }

        .pustakawan-mascot {
            width: 3rem;
            height: 3rem;
            object-fit: contain;
            margin-bottom: 1.25rem;
        }

        .pustakawan-nav-list {
            width: 100%;
            padding: 0 1.25rem;
            box-sizing: border-box;
        }

        .pustakawan-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.85rem 0.45rem;
            color: #FFFFFF;
            font-size: 0.8125rem;
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.55);
            border-radius: 0.5rem;
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        .pustakawan-nav-link:last-child {
            border-bottom: none;
        }

        .pustakawan-nav-link svg {
            width: 1.15rem;
            height: 1.15rem;
            flex-shrink: 0;
            fill: currentColor;
        }

        .pustakawan-nav-link:hover,
        .pustakawan-nav-link:focus-visible {
            color: #FFFFFF;
            background-color: rgba(255, 255, 255, 0.28);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .pustakawan-nav-link:active,
        .pustakawan-nav-link.is-active {
            color: #2563EB;
            background-color: rgba(255, 255, 255, 0.34);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .pustakawan-main {
            flex: 1;
            min-width: 0;
            padding: 2rem 2.5rem 3rem;
            box-sizing: border-box;
        }

        .pustakawan-topbar {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 2.75rem;
            margin-bottom: 2rem;
        }

        .pustakawan-back-btn {
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            color: #2C3E50;
            padding: 0.35rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .kelola-buku-toolbar {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .kelola-buku-search-box {
            position: relative;
            width: 100%;
            max-width: 16.5rem;
        }

        .kelola-buku-search-input {
            width: 100%;
            padding: 0.5rem 2.25rem 0.5rem 2.25rem;
            border-radius: 9999px;
            border: none;
            background-color: #EFEFF1;
            color: #2C3E50;
            font-size: 0.8125rem;
            box-sizing: border-box;
        }

        .kelola-buku-chip {
            padding: 0.38rem 1.15rem;
            border-radius: 9999px;
            border: 1px solid transparent;
            background-color: #FFFFFF;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .kelola-buku-chip[data-chip="Baru"] {
            border-color: #F4CFA0;
            color: #F2BE85;
        }

        .kelola-buku-chip[data-chip="Baru"].is-active {
            background-color: #F2A65A;
            border-color: #F2A65A;
            color: #FFFFFF;
        }

        .kelola-buku-chip[data-chip="Anak"] {
            border-color: #D9D68A;
            color: #C9C86E;
        }

        .kelola-buku-chip[data-chip="Anak"].is-active {
            background-color: var(--pustakawan-accent);
            border-color: var(--pustakawan-accent);
            color: #FFFFFF;
        }

        .kelola-buku-chip[data-chip="Fiksi"] {
            border-color: #BAE3F0;
            color: #7CC5DF;
        }

        .kelola-buku-chip[data-chip="Fiksi"].is-active {
            background-color: #8FD3EC;
            border-color: #8FD3EC;
            color: #FFFFFF;
        }

        .kelola-buku-chip[data-chip="Non-fiksi"] {
            border-color: #4A5568;
            color: #334155;
        }

        .kelola-buku-chip[data-chip="Non-fiksi"].is-active {
            background-color: #465362;
            border-color: #465362;
            color: #FFFFFF;
        }

        .kelola-buku-result-count {
            margin: 0 0 1.5rem;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #1E293B;
        }

        .kelola-buku-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 2.25rem;
            align-items: flex-start;
            margin-bottom: 2.5rem;
        }

        .buku-card-item {
            width: 9.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            text-decoration: none;
            color: inherit;
        }

        .buku-cover-box {
            position: relative;
            width: 100%;
            aspect-ratio: 2 / 3;
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            margin-bottom: 0.75rem;
        }

        .buku-cover-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .buku-stock-badge {
            position: absolute;
            right: 0.45rem;
            bottom: 0.45rem;
            width: 1.5rem;
            height: 1.5rem;
            border-radius: 9999px;
            background-color: rgba(201, 200, 110, 0.92);
            color: #FFFFFF;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .buku-card-title {
            margin: 0;
            font-size: 0.875rem;
            font-weight: 700;
            color: #334155;
            line-height: 1.3;
        }

        .buku-card-author {
            margin: 0.2rem 0 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #334155;
            line-height: 1.3;
        }

        .buku-card-tags {
            margin: 0;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1.35;
        }

        .buku-tag-baru {
            color: #F2BE85;
        }

        .buku-tag-anak {
            color: #C9C86E;
        }

        .buku-tag-fiksi {
            color: #A6D8EA;
        }

        .buku-tag-nonfiksi {
            color: #64748B;
        }

        .buku-tag-sep {
            color: #94A3B8;
            margin: 0 0.1rem;
        }

        .tambah-buku-section-title {
            margin: 0 0 1rem;
            font-size: 0.875rem;
            font-weight: 700;
            color: #1E293B;
        }

        .tambah-buku-slot-card {
            width: 9.5rem;
            aspect-ratio: 2 / 3;
            border-radius: 0.75rem;
            border: 1px solid #465362;
            background-color: #FFFFFF;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            text-decoration: none;
            color: #334155;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .tambah-buku-slot-card:hover {
            background-color: #F8FAFC;
        }

        @media (max-width: 768px) {
            .pustakawan-shell {
                flex-direction: column;
            }
            .pustakawan-sidebar {
                width: 100%;
                padding-bottom: 0.75rem;
            }
            .pustakawan-main {
                padding: 1.5rem 1rem 2.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="pustakawan-shell">
        <aside class="pustakawan-sidebar">
            <img src="{{ asset('images/Pita.png') }}" alt="Pita Hiasan" class="pustakawan-sidebar-ribbon" onerror="this.style.display='none'">
            <div class="pustakawan-brand">batabutu</div>
            <p class="pustakawan-admin-label">{{ $adminName }}</p>
            <img src="{{ asset('images/doodle-admin-sidebar.png') }}" alt="Maskot Pustakawan" class="pustakawan-mascot" onerror="this.style.display='none'">

            <nav class="pustakawan-nav-list" aria-label="Menu Pustakawan">
                <a href="{{ $pengaturanUrl }}" data-nav-key="pengaturan" class="pustakawan-nav-link {{ $activeNav === 'pengaturan' ? 'is-active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" />
                    </svg>
                    <span>Pengaturan</span>
                </a>
                <a href="{{ $dashboardUrl }}" data-nav-key="dashboard" class="pustakawan-nav-link {{ $activeNav === 'dashboard' ? 'is-active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M11.25 4.533A9.707 9.707 0 006 3a9.735 9.735 0 00-3.25.555.75.75 0 00-.5.707v14.25a.75.75 0 001 .707A8.237 8.237 0 016 18.75c1.995 0 3.823.707 5.25 1.886V4.533zM12.75 20.636A8.214 8.214 0 0118 18.75c.966 0 1.89.166 2.75.47a.75.75 0 001-.708V4.262a.75.75 0 00-.5-.707A9.735 9.735 0 0018 3a9.707 9.707 0 00-5.25 1.533v16.103z" />
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ $pinjamBukuUrl }}" data-nav-key="pinjam-buku" class="pustakawan-nav-link {{ $activeNav === 'pinjam-buku' ? 'is-active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M6.32 2.577a49.255 49.255 0 0111.36 0c1.497.174 2.57 1.46 2.57 2.93V21a.75.75 0 01-1.085.67L12 18.089l-7.165 3.583A.75.75 0 013.75 21V5.507c0-1.47 1.073-2.756 2.57-2.93z" clip-rule="evenodd" />
                    </svg>
                    <span>Pinjam Buku</span>
                </a>
                <a href="{{ $aktivitasUrl }}" data-nav-key="aktivitas" class="pustakawan-nav-link {{ $activeNav === 'aktivitas' ? 'is-active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zM12.75 6a.75.75 0 00-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 000-1.5h-3.75V6z" clip-rule="evenodd" />
                    </svg>
                    <span>Aktivitas Terbaru</span>
                </a>
            </nav>
        </aside>

        <main class="pustakawan-main">
            <div class="pustakawan-topbar">
                <a href="{{ $backUrl }}" aria-label="Kembali" class="pustakawan-back-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 1.25rem; height: 1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>

                <div style="display: inline-flex; align-items: center; gap: 0.9rem;">
                    <img src="{{ asset('images/doodle-kelola-buku.png') }}" alt="Maskot Kelola Buku" style="width: 3rem; height: 3rem; object-fit: contain; flex-shrink: 0;" onerror="this.style.display='none'">
                    <h1 style="margin: 0; font-size: 1.625rem; font-weight: 700; color: #2C3E50; line-height: 1.2;">Kelola Buku</h1>
                </div>
            </div>

            <div class="kelola-buku-toolbar">
                <div class="kelola-buku-search-box">
                    <span style="position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); color: #64748B; display: inline-flex; pointer-events: none;">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 0.95rem; height: 0.95rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                        </svg>
                    </span>
                    <input id="kelola-buku-search" type="text" value="{{ $defaultQuery }}" placeholder="Cari buku" aria-label="Cari buku" class="kelola-buku-search-input focus:outline-none">
                    <button id="kelola-buku-mic" type="button" aria-label="Pencarian suara" style="position: absolute; right: 0.65rem; top: 50%; transform: translateY(-50%); border: none; background: transparent; color: #475569; cursor: pointer; display: inline-flex;">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 0.95rem; height: 0.95rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                        </svg>
                    </button>
                </div>

                @foreach ($filterChips as $chip)
                    <button
                        type="button"
                        data-chip="{{ $chip }}"
                        class="kelola-buku-chip {{ $defaultFilter === $chip ? 'is-active' : '' }}"
                    >
                        {{ $chip }}
                    </button>
                @endforeach
            </div>

            <p id="kelola-buku-count" class="kelola-buku-result-count"></p>

            <div id="kelola-buku-grid" class="kelola-buku-grid">
                @foreach ($bukuItems as $buku)
                    @php
                        $tags = $buku['tags'] ?? [];
                        $tagsStr = implode(',', $tags);
                    @endphp
                    <a
                        href="{{ $buku['url'] ?? $editBukuBaseUrl }}"
                        class="buku-card-item"
                        data-judul="{{ strtolower($buku['judul']) }}"
                        data-penulis="{{ strtolower($buku['penulis']) }}"
                        data-tags="{{ strtolower($tagsStr) }}"
                    >
                        <div class="buku-cover-box">
                            <img
                                src="{{ asset($buku['cover']) }}"
                                alt="{{ $buku['judul'] }}"
                                onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 300%22><rect width=%22200%22 height=%22300%22 fill=%22%23F1F5F9%22/><text x=%22100%22 y=%22155%22 font-size=%2213%22 text-anchor=%22middle%22 fill=%22%2364748B%22>Cover</text></svg>'"
                            >
                            <span class="buku-stock-badge">{{ $buku['stok'] }}</span>
                        </div>
                        <p class="buku-card-title">{{ $buku['judul'] }}</p>
                        <p class="buku-card-author">{{ $buku['penulis'] }}</p>
                        <p class="buku-card-tags">
                            @foreach ($tags as $idx => $tag)
                                @php
                                    $lowerTag = strtolower($tag);
                                    $tagClass = match ($lowerTag) {
                                        'baru' => 'buku-tag-baru',
                                        'anak' => 'buku-tag-anak',
                                        'fiksi' => 'buku-tag-fiksi',
                                        default => 'buku-tag-nonfiksi',
                                    };
                                @endphp
                                @if ($idx > 0)
                                    <span class="buku-tag-sep">&middot;</span>
                                @endif
                                <span class="{{ $tagClass }}">{{ $tag }}</span>
                            @endforeach
                        </p>
                    </a>
                @endforeach
            </div>

            <div>
                <h2 class="tambah-buku-section-title">Tambah Buku</h2>
                <a href="{{ $tambahBukuUrl }}" class="tambah-buku-slot-card">
                    <span style="font-size: 1.25rem; font-weight: 500; line-height: 1;">+</span>
                    <span>Tambah buku</span>
                </a>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navLinks = Array.from(document.querySelectorAll('.pustakawan-nav-link'));
            navLinks.forEach((link) => {
                link.addEventListener('pointerdown', () => {
                    navLinks.forEach((item) => item.classList.remove('is-active'));
                    link.classList.add('is-active');
                });
            });

            const searchInput = document.getElementById('kelola-buku-search');
            const micBtn = document.getElementById('kelola-buku-mic');
            const chips = Array.from(document.querySelectorAll('.kelola-buku-chip'));
            const cards = Array.from(document.querySelectorAll('#kelola-buku-grid .buku-card-item'));
            const countEl = document.getElementById('kelola-buku-count');

            let activeChip = @json($defaultFilter);

            function applyBukuFilter() {
                const rawQuery = (searchInput?.value || '').trim();
                const q = rawQuery.toLowerCase();
                let visibleCount = 0;

                cards.forEach((card) => {
                    const judul = card.dataset.judul || '';
                    const penulis = card.dataset.penulis || '';
                    const tags = (card.dataset.tags || '').split(',').map((t) => t.trim());

                    const queryMatch = !q || judul.includes(q) || penulis.includes(q);
                    const chipMatch = !activeChip || tags.includes(activeChip.toLowerCase());

                    const show = queryMatch && chipMatch;
                    card.style.display = show ? '' : 'none';
                    if (show) visibleCount++;
                });

                if (countEl) {
                    countEl.textContent = rawQuery
                        ? `${visibleCount} hasil untuk "${rawQuery}"`
                        : `${visibleCount} buku tersedia`;
                }
            }

            chips.forEach((chip) => {
                chip.addEventListener('click', () => {
                    const clickedVal = chip.dataset.chip || '';
                    if (activeChip === clickedVal) {
                        activeChip = '';
                        chip.classList.remove('is-active');
                    } else {
                        activeChip = clickedVal;
                        chips.forEach((c) => c.classList.remove('is-active'));
                        chip.classList.add('is-active');
                    }
                    applyBukuFilter();
                });
            });

            searchInput?.addEventListener('input', applyBukuFilter);
            micBtn?.addEventListener('click', () => searchInput?.focus());

            applyBukuFilter();
        });
    </script>
</body>
</html>