@php
    $adminName = $adminName ?? 'Admin007';
    $activeNav = $activeNav ?? 'pinjam-buku';
    $backUrl = $backUrl ?? url('/preview-pustakawan-dashboard');
    $pengaturanUrl = $pengaturanUrl ?? url('/preview-pustakawan-pengaturan');
    $dashboardUrl = $dashboardUrl ?? url('/preview-pustakawan-dashboard');
    $pinjamBukuUrl = $pinjamBukuUrl ?? url('/preview-pustakawan-pinjam-buku');
    $aktivitasUrl = $aktivitasUrl ?? url('/preview-pustakawan-aktivitas');
    $defaultPeriode = $defaultPeriode ?? 'Minggu ini';

    $peminjamanItems = $peminjamanItems ?? [
        [
            'judul' => 'Sense and Sensibility',
            'penulis' => 'Jane Austen',
            'peminjam' => 'emmareg@gmail.com',
            'tanggal_pinjam' => '29-12-2026',
            'kedaluwarsa' => '04-01-2027',
            'sisa_stok' => '1 dari 4',
            'periode' => 'minggu_ini',
        ],
        [
            'judul' => 'Beautiful Boy',
            'penulis' => 'David Sheff',
            'peminjam' => 'emmareg@gmail.com',
            'tanggal_pinjam' => '29-12-2026',
            'kedaluwarsa' => '04-01-2027',
            'sisa_stok' => '0 dari 2',
            'periode' => 'minggu_ini',
        ],
    ];

    $opsiPeriode = [
        'sejak_awal' => 'Sejak awal',
        '6_bulan' => '6 bulan terakhir',
        '3_bulan' => '3 bulan terakhir',
        'bulan_ini' => 'Bulan ini',
        'minggu_ini' => 'Minggu ini',
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>batabutu — Peminjaman Baru</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .pustakawan-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
            background-color: #FFFFFF;
            color: #2C3E50;
            overflow-x: hidden;
        }

        .pustakawan-sidebar {
            width: 13.5rem;
            flex-shrink: 0;
            background-color: #C9C86E;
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
            color: #2563EB;
        }

        .pustakawan-nav-link:active,
        .pustakawan-nav-link.is-active {
            color: #1D4ED8;
            background-color: rgba(255, 255, 255, 0.28);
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

        .peminjaman-title-group {
            display: inline-flex;
            align-items: center;
            gap: 0.9rem;
        }

        .peminjaman-title-mascot {
            width: 3rem;
            height: 3rem;
            object-fit: contain;
            flex-shrink: 0;
            display: block;
        }

        .peminjaman-page-title {
            margin: 0;
            font-size: 1.625rem;
            font-weight: 900;
            color: #2C3E50;
            line-height: 1.2;
        }

        .peminjaman-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .peminjaman-search-box {
            position: relative;
            width: 100%;
            max-width: 14rem;
        }

        .peminjaman-search-input {
            width: 100%;
            padding: 0.5rem 2.25rem 0.5rem 2.25rem;
            border-radius: 9999px;
            border: none;
            background-color: #EFEFF1;
            color: #2C3E50;
            font-size: 0.8125rem;
            box-sizing: border-box;
        }

        .peminjaman-search-input::placeholder {
            color: #8E95A0;
        }

        .peminjaman-search-icon-left {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748B;
            pointer-events: none;
            display: inline-flex;
        }

        .peminjaman-mic-btn {
            position: absolute;
            right: 0.65rem;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #475569;
            cursor: pointer;
            padding: 0.15rem;
            display: inline-flex;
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

        /* Dropdown Histori */
        .histori-picker-wrap {
            position: relative;
            display: inline-flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .histori-pill-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.48rem 1.25rem;
            border-radius: 9999px;
            border: none;
            background-color: #465362;
            color: #FFFFFF;
            font-size: 0.8125rem;
            font-weight: 600;
            cursor: pointer;
            line-height: 1.2;
        }

        .histori-pill-btn:hover {
            background-color: #384350;
        }

        .histori-popover-menu {
            display: none;
            position: absolute;
            top: calc(100% + 0.35rem);
            right: 0;
            z-index: 30;
            min-width: 11.5rem;
            padding: 0.35rem 0;
            border-radius: 0.65rem;
            background-color: #FFFFFF;
            border: 1px solid #E2E8F0;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
            text-align: left;
        }

        .histori-popover-menu.is-open {
            display: block;
        }

        .histori-option-btn {
            display: block;
            width: 100%;
            padding: 0.65rem 1.1rem;
            border: none;
            background: transparent;
            color: #475569;
            font-size: 0.875rem;
            font-weight: 500;
            text-align: left;
            cursor: pointer;
            box-sizing: border-box;
        }

        .histori-option-btn:hover {
            background-color: #F1F5F9;
        }

        .histori-option-btn.is-selected {
            background-color: #465362;
            color: #FFFFFF;
            font-weight: 600;
        }

        .peminjaman-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .peminjaman-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.8125rem;
            color: #2C3E50;
        }

        .peminjaman-table thead th {
            text-align: left;
            font-weight: 700;
            color: #1E293B;
            padding: 0.65rem 1rem 0.85rem;
            border-bottom: 1.5px solid #D9D68A;
        }

        .peminjaman-table thead th.col-stok-head {
            text-align: right;
            white-space: nowrap;
        }

        .peminjaman-table tbody tr {
            border-bottom: 1px solid #F3F2D8;
        }

        .peminjaman-table tbody td {
            padding: 1.25rem 1rem;
            vertical-align: middle;
            font-weight: 500;
            color: #334155;
        }

        .peminjaman-table tbody td.col-stok-cell {
            text-align: right;
            font-weight: 600;
            color: #1E293B;
            white-space: nowrap;
        }

        .peminjaman-date-list {
            margin: 0;
            padding-left: 1rem;
            list-style-type: disc;
            line-height: 1.55;
            font-size: 0.75rem;
            color: #334155;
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
        {{-- Sidebar Kiri --}}
        <aside class="pustakawan-sidebar">
            <img
                src="{{ asset('images/Pita.png') }}"
                alt="Pita Hiasan"
                class="pustakawan-sidebar-ribbon"
                onerror="this.style.display='none'"
            >

            <div class="pustakawan-brand">batabutu</div>
            <p class="pustakawan-admin-label">{{ $adminName }}</p>

            <img
                src="{{ asset('images/doodle-admin-sidebar.png') }}"
                alt="Maskot Pustakawan"
                class="pustakawan-mascot"
                onerror="this.style.display='none'"
            >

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

        {{-- Konten Utama Peminjaman Baru --}}
        <main class="pustakawan-main">
            <div class="pustakawan-topbar">
                <a href="{{ $backUrl }}" aria-label="Kembali" class="pustakawan-back-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 1.25rem; height: 1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>

                <div class="peminjaman-title-group">
                    <img
                        src="{{ asset('images/doodle-peminjaman-baru.png') }}"
                        alt="Maskot Peminjaman Baru"
                        class="peminjaman-title-mascot"
                        onerror="this.style.display='none'"
                    >
                    <h1 class="peminjaman-page-title">Peminjaman Baru</h1>
                </div>
            </div>

            {{-- Toolbar Pencarian & Filter Histori --}}
            <div class="peminjaman-toolbar">
                <div class="peminjaman-search-box">
                    <span class="peminjaman-search-icon-left" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 0.95rem; height: 0.95rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                        </svg>
                    </span>
                    <input
                        id="peminjaman-search-input"
                        type="text"
                        placeholder="Cari"
                        aria-label="Cari peminjaman baru"
                        class="peminjaman-search-input focus:outline-none"
                    >
                    <button id="peminjaman-mic-btn" type="button" aria-label="Pencarian suara" class="peminjaman-mic-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 0.95rem; height: 0.95rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                        </svg>
                    </button>
                </div>

                <div class="histori-picker-wrap">
                    <input type="hidden" id="histori-periode-input" name="periode" value="minggu_ini">
                    <button id="btn-histori-toggle" type="button" class="histori-pill-btn" aria-expanded="false">
                        <span id="histori-periode-label">{{ $defaultPeriode }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 0.9rem; height: 0.9rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div id="histori-popover" class="histori-popover-menu" role="listbox" aria-label="Filter rentang waktu histori">
                        @foreach ($opsiPeriode as $keyPeriode => $labelPeriode)
                            <button
                                type="button"
                                data-periode-key="{{ $keyPeriode }}"
                                data-periode-label="{{ $labelPeriode }}"
                                class="histori-option-btn {{ $keyPeriode === 'minggu_ini' ? 'is-selected' : '' }}"
                            >
                                {{ $labelPeriode }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Tabel Peminjaman Baru --}}
            <div class="peminjaman-table-wrap">
                <table class="peminjaman-table">
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Nama Penulis</th>
                            <th>Peminjam</th>
                            <th>Masa peminjaman</th>
                            <th class="col-stok-head">Sisa stok</th>
                        </tr>
                    </thead>
                    <tbody id="peminjaman-tbody">
                        @foreach ($peminjamanItems as $item)
                            @php
                                $teksStok = $item['sisa_stok'] ?? null;
                                if ($teksStok === null || $teksStok === '') {
                                    $sisaAngka = $item['stok_tersedia'] ?? $item['sisa'] ?? 0;
                                    $totalAngka = $item['stok_total'] ?? $item['total'] ?? 0;
                                    $teksStok = "{$sisaAngka} dari {$totalAngka}";
                                }
                            @endphp
                            <tr class="peminjaman-row" data-periode="{{ $item['periode'] ?? 'minggu_ini' }}">
                                <td>{{ $item['judul'] }}</td>
                                <td>{{ $item['penulis'] }}</td>
                                <td>{{ $item['peminjam'] }}</td>
                                <td>
                                    <ul class="peminjaman-date-list">
                                        <li>Tanggal Peminjaman: {{ $item['tanggal_pinjam'] }}</li>
                                        <li>Kedaluwarsa: {{ $item['kedaluwarsa'] }}</li>
                                    </ul>
                                </td>
                                <td class="col-stok-cell">{{ $teksStok }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <p id="peminjaman-empty-msg" style="display: none; padding: 1.5rem 1rem; font-size: 0.8125rem; color: #64748B;">
                    Tidak ada data peminjaman yang cocok.
                </p>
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

            const searchInput = document.getElementById('peminjaman-search-input');
            const rows = Array.from(document.querySelectorAll('#peminjaman-tbody .peminjaman-row'));
            const emptyMsg = document.getElementById('peminjaman-empty-msg');
            const micBtn = document.getElementById('peminjaman-mic-btn');

            const historiToggle = document.getElementById('btn-histori-toggle');
            const historiPopover = document.getElementById('histori-popover');
            const historiLabel = document.getElementById('histori-periode-label');
            const historiInput = document.getElementById('histori-periode-input');
            const historiOptions = Array.from(document.querySelectorAll('.histori-option-btn'));

            let selectedPeriode = 'minggu_ini';

            function applyFilter() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                let visibleCount = 0;

                rows.forEach((row) => {
                    const textMatch = !q || row.textContent.toLowerCase().includes(q);
                    const rowPeriode = row.dataset.periode || 'minggu_ini';
                    const periodeMatch = selectedPeriode === 'sejak_awal' || rowPeriode === selectedPeriode;
                    const show = textMatch && periodeMatch;

                    row.style.display = show ? '' : 'none';
                    if (show) visibleCount++;
                });

                if (emptyMsg) {
                    emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            }

            historiToggle?.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = historiPopover?.classList.toggle('is-open');
                historiToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            historiOptions.forEach((btn) => {
                btn.addEventListener('click', () => {
                    selectedPeriode = btn.dataset.periodeKey || 'minggu_ini';
                    const labelText = btn.dataset.periodeLabel || 'Minggu ini';

                    if (historiInput) historiInput.value = selectedPeriode;
                    if (historiLabel) historiLabel.textContent = labelText;

                    historiOptions.forEach((item) => item.classList.remove('is-selected'));
                    btn.classList.add('is-selected');

                    historiPopover?.classList.remove('is-open');
                    historiToggle?.setAttribute('aria-expanded', 'false');
                    applyFilter();
                });
            });

            document.addEventListener('click', (e) => {
                if (!historiPopover?.contains(e.target) && e.target !== historiToggle) {
                    historiPopover?.classList.remove('is-open');
                    historiToggle?.setAttribute('aria-expanded', 'false');
                }
            });

            searchInput?.addEventListener('input', applyFilter);
            micBtn?.addEventListener('click', () => searchInput?.focus());
        });
    </script>
</body>
</html>