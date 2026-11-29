@php
    $adminName = $adminName ?? 'Admin007';
    $backUrl = $backUrl ?? url('/preview-pustakawan-dashboard');
    $pengaturanUrl = $pengaturanUrl ?? url('/preview-pustakawan-pengaturan');
    $dashboardUrl = $dashboardUrl ?? url('/preview-pustakawan-dashboard');
    $pinjamBukuUrl = $pinjamBukuUrl ?? url('/preview-pustakawan-pinjam-buku');
    $aktivitasUrl = $aktivitasUrl ?? url('/preview-pustakawan-aktivitas');
    $activeNav = $activeNav ?? '';
    $antreanItems = $antreanItems ?? [
        [
            'email' => 'emmareg@gmail.com',
            'judul' => 'Sense and Sensibility',
            'penulis' => 'Jane Austen',
            'masuk' => '19-12-2026',
            'tersedia' => '29-12-2026',
            'kedaluwarsa' => '04-01-2027',
        ],
        [
            'email' => 'emmareg@gmail.com',
            'judul' => 'Beautiful Boy',
            'penulis' => 'David Sheff',
            'masuk' => '19-12-2026',
            'tersedia' => '29-12-2026',
            'kedaluwarsa' => '04-01-2027',
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>batabutu — Antrean Pustakawan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html, body, button, input, select, textarea, table, th, td {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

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

        .antrean-search-box {
            position: relative;
            width: 100%;
            max-width: 18rem;
            margin-bottom: 2rem;
        }

        .antrean-search-input {
            width: 100%;
            padding: 0.5rem 2.5rem 0.5rem 2.5rem;
            border-radius: 9999px;
            border: none;
            background-color: #EFEFF1;
            color: #2C3E50;
            font-size: 0.8125rem;
            box-sizing: border-box;
        }

        .antrean-search-input::placeholder {
            color: #8E95A0;
        }

        .antrean-search-icon-left {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748B;
            pointer-events: none;
            display: inline-flex;
        }

        .antrean-mic-btn {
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

        .antrean-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .antrean-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
            color: #2C3E50;
        }

        .antrean-table thead th {
            text-align: left;
            font-weight: 700;
            font-size: 0.875rem;
            color: #1E293B;
            padding: 0.75rem 1rem;
            border-bottom: 1.5px solid #D9D68A;
        }

        .antrean-table tbody tr {
            border-bottom: 1px solid #F3F2D8;
        }

        .antrean-table tbody td {
            padding: 1.15rem 1rem;
            vertical-align: middle;
            font-weight: 400;
            font-size: 0.875rem;
            color: #334155;
        }

        .antrean-date-list {
            margin: 0;
            padding-left: 1rem;
            list-style-type: disc;
            line-height: 1.6;
            font-size: 0.8125rem;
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

        {{-- Konten Utama Antrean --}}
        <main class="pustakawan-main">
            <div class="pustakawan-topbar">
                <a href="{{ $backUrl }}" aria-label="Kembali" class="pustakawan-back-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 1.25rem; height: 1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>

                <div class="flex items-center gap-4">
                    <img
                        src="{{ asset('images/doodle-antrean.png') }}"
                        alt="Maskot Antrean"
                        class="w-12 h-12 object-contain shrink-0"
                        onerror="this.style.display='none'"
                    >
                    <h1 class="text-2xl sm:text-[26px] font-bold text-[#2C3E50]">
                        Antrean
                    </h1>
                </div>
            </div>

            {{-- Kotak Pencarian --}}
            <div class="antrean-search-box">
                <span class="antrean-search-icon-left" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 0.95rem; height: 0.95rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                </span>
                <input
                    id="antrean-search-input"
                    type="text"
                    placeholder="Cari"
                    aria-label="Cari antrean"
                    class="antrean-search-input focus:outline-none"
                >
                <button id="antrean-mic-btn" type="button" aria-label="Pencarian suara" class="antrean-mic-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 0.95rem; height: 0.95rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                    </svg>
                </button>
            </div>

            {{-- Tabel Antrean --}}
            <div class="antrean-table-wrap">
                <table class="antrean-table">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="antrean-tbody">
                        @foreach ($antreanItems as $item)
                            @php $statusItem = $item['status'] ?? 'pending'; @endphp
                            <tr class="antrean-row">
                                <td>{{ $item['email'] }}</td>
                                <td>{{ $item['judul'] }}</td>
                                <td>{{ $item['penulis'] }}</td>
                                <td>
                                    <ul class="antrean-date-list">
                                        <li>Masuk antrean: {{ $item['masuk'] }}</li>
                                        <li>Tanggal Tersedia: {{ $item['tersedia'] }}</li>
                                        <li>Kedaluwarsa: {{ $item['kedaluwarsa'] }}</li>
                                    </ul>
                                </td>
                                <td>
                                    @if ($statusItem === 'pending' && !empty($item['id']))
                                        <div style="display: flex; flex-direction: column; gap: 0.35rem;">
                                            <form method="POST" action="{{ route('admin.sirkulasi.approve', $item['id']) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" style="width: 100%; padding: 0.35rem 0.7rem; border: none; border-radius: 0.5rem; background: #15803D; color: #FFFFFF; font-size: 0.75rem; font-weight: 600; cursor: pointer;">
                                                    Setujui
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.sirkulasi.reject', $item['id']) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" style="width: 100%; padding: 0.35rem 0.7rem; border: none; border-radius: 0.5rem; background: #E04F44; color: #FFFFFF; font-size: 0.75rem; font-weight: 600; cursor: pointer;">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @elseif ($statusItem === 'dipinjam' && !empty($item['id']))
                                        <form method="POST" action="{{ route('admin.sirkulasi.return', $item['id']) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" style="padding: 0.35rem 0.7rem; border: none; border-radius: 0.5rem; background: #465362; color: #FFFFFF; font-size: 0.75rem; font-weight: 600; cursor: pointer;">
                                                Catat Kembali
                                            </button>
                                        </form>
                                    @else
                                        <span style="font-size: 0.75rem; font-weight: 600; color: #64748B;">
                                            {{ ucfirst($statusItem) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <p id="antrean-empty-msg" style="display: none; padding: 1.5rem 1rem; font-size: 0.8125rem; color: #64748B;">
                    Tidak ada data antrean yang cocok.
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

            const searchInput = document.getElementById('antrean-search-input');
            const rows = Array.from(document.querySelectorAll('#antrean-tbody .antrean-row'));
            const emptyMsg = document.getElementById('antrean-empty-msg');
            const micBtn = document.getElementById('antrean-mic-btn');

            searchInput?.addEventListener('input', (e) => {
                const q = e.target.value.trim().toLowerCase();
                let visibleCount = 0;

                rows.forEach((row) => {
                    const text = row.textContent.toLowerCase();
                    const match = !q || text.includes(q);
                    row.style.display = match ? '' : 'none';
                    if (match) visibleCount++;
                });

                if (emptyMsg) {
                    emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            });

            micBtn?.addEventListener('click', () => {
                searchInput?.focus();
            });
        });
    </script>
</body>
</html>