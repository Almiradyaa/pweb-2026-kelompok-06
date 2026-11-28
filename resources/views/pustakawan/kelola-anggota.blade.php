@php
    $adminName = $adminName ?? 'Admin007';
    $activeNav = $activeNav ?? 'dashboard';
    $backUrl = $backUrl ?? url('/preview-pustakawan-dashboard');
    $pengaturanUrl = $pengaturanUrl ?? url('/preview-pustakawan-pengaturan');
    $dashboardUrl = $dashboardUrl ?? url('/preview-pustakawan-dashboard');
    $pinjamBukuUrl = $pinjamBukuUrl ?? url('/preview-pustakawan-pinjam-buku');
    $aktivitasUrl = $aktivitasUrl ?? url('/preview-pustakawan-aktivitas');

    $anggotaItems = $anggotaItems ?? [
        [
            'id' => 1,
            'nama' => 'Emma',
            'email' => 'emmareg@gmail.com',
            'status' => 'Aktif',
            'bergabung_sejak' => '24-11-2026',
            'pinjaman' => [
                [
                    'judul' => 'Sense and Sensibility',
                    'tanggal_pinjam' => '29-12-2026',
                    'kedaluwarsa' => '04-01-2027',
                ],
                [
                    'judul' => 'Persuasion',
                    'tanggal_pinjam' => '29-12-2026',
                    'kedaluwarsa' => '04-01-2027',
                ],
            ],
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>batabutu — Kelola Anggota</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --pustakawan-accent: #C9C86E;
            --pustakawan-accent-border: #D9D68A;
            --pustakawan-accent-row-border: #F3F2D8;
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

        .anggota-search-box {
            position: relative;
            width: 100%;
            max-width: 18rem;
            margin-bottom: 2rem;
        }

        .anggota-search-input {
            width: 100%;
            padding: 0.5rem 2.25rem 0.5rem 2.25rem;
            border-radius: 9999px;
            border: none;
            background-color: #EFEFF1;
            color: #2C3E50;
            font-size: 0.8125rem;
            box-sizing: border-box;
        }

        .anggota-search-input::placeholder {
            color: #8E95A0;
        }

        .anggota-search-icon-left {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748B;
            pointer-events: none;
            display: inline-flex;
        }

        .anggota-mic-btn {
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

        .anggota-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .anggota-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 1rem;
            color: #2C3E50;
        }

        .anggota-table thead th {
            text-align: left;
            font-weight: 900;
            color: #1E293B;
            padding: 0.65rem 1rem 0.85rem;
            border-bottom: 1.5px solid var(--pustakawan-accent-border);
        }

        .anggota-table tbody tr {
            border-bottom: 1px solid var(--pustakawan-accent-row-border);
        }

        .anggota-table tbody td {
            padding: 1.35rem 1rem;
            vertical-align: top;
            font-weight: 500;
            color: #334155;
        }

        .pinjaman-anggota-item + .pinjaman-anggota-item {
            margin-top: 0.85rem;
        }

        .pinjaman-anggota-judul {
            margin: 0 0 0.2rem;
            font-size: 0.9rem;
            font-weight: 700;
            color: #1E293B;
        }

        .pinjaman-anggota-dates {
            margin: 0;
            padding-left: 1rem;
            list-style-type: disc;
            font-size: 0.8rem;
            line-height: 1.5;
            color: #334155;
        }

        .anggota-status-aktif {
            margin: 0 0 0.35rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #86EFAC;
        }

        .anggota-status-diblokir {
            margin: 0 0 0.35rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #E04F44;
        }

        .anggota-joined-text {
            margin: 0 0 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #334155;
            line-height: 1.4;
        }

        .btn-ban-anggota {
            padding: 0.38rem 1.25rem;
            border-radius: 9999px;
            border: 1px solid #D47A82;
            background-color: #FFFFFF;
            color: #C4525B;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-ban-anggota:hover {
            background-color: #FFF5F5;
        }

        /* Modal Konfirmasi Ban (Glassmorphism) */
        .ban-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 50;
            align-items: center;
            justify-content: center;
            padding: 1.25rem;
            background-color: rgba(15, 23, 42, 0.14);
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
        }

        .ban-modal-backdrop.is-open {
            display: flex;
        }

        .ban-modal-card {
            width: 100%;
            max-width: 18.5rem;
            padding: 1.5rem 1.35rem 1.35rem;
            border-radius: 1.25rem;
            background-color: rgba(244, 246, 248, 0.85);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.75);
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.18);
            text-align: center;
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
                    <img src="{{ asset('images/doodle-kelola-anggota.png') }}" alt="Maskot Kelola Anggota" style="width: 3rem; height: 3rem; object-fit: contain; flex-shrink: 0;" onerror="this.style.display='none'">
                    <h1 style="margin: 0; font-size: 1.625rem; font-weight: 900; color: #2C3E50; line-height: 1.2;">Kelola Anggota</h1>
                </div>
            </div>

            <div class="anggota-search-box">
                <span class="anggota-search-icon-left" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 0.95rem; height: 0.95rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                </span>
                <input id="anggota-search-input" type="text" placeholder="Cari anggota" aria-label="Cari anggota" class="anggota-search-input focus:outline-none">
                <button id="anggota-mic-btn" type="button" aria-label="Pencarian suara" class="anggota-mic-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 0.95rem; height: 0.95rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                    </svg>
                </button>
            </div>

            <div class="anggota-table-wrap">
                <table class="anggota-table">
                    <thead>
                        <tr>
                            <th>Nama Anggota</th>
                            <th>Email</th>
                            <th>Buku Dipinjam</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="anggota-tbody">
                        @foreach ($anggotaItems as $anggota)
                            @php $isBanned = strtolower($anggota['status'] ?? 'aktif') !== 'aktif'; @endphp
                            <tr class="anggota-row" data-banned="{{ $isBanned ? '1' : '0' }}">
                                <td>{{ $anggota['nama'] }}</td>
                                <td>{{ $anggota['email'] }}</td>
                                <td>
                                    @foreach ($anggota['pinjaman'] ?? [] as $pinjam)
                                        <div class="pinjaman-anggota-item">
                                            <p class="pinjaman-anggota-judul">{{ $pinjam['judul'] }}</p>
                                            <ul class="pinjaman-anggota-dates">
                                                <li>Tanggal Peminjaman: {{ $pinjam['tanggal_pinjam'] }}</li>
                                                <li>Kedaluwarsa: {{ $pinjam['kedaluwarsa'] }}</li>
                                            </ul>
                                        </div>
                                    @endforeach
                                </td>
                                <td>
                                    <p class="anggota-status-label {{ $isBanned ? 'anggota-status-diblokir' : 'anggota-status-aktif' }}">
                                        {{ $isBanned ? 'Diblokir' : ($anggota['status'] ?? 'Aktif') }}
                                    </p>
                                    <p class="anggota-joined-text">
                                        Anggota sejak:<br>{{ $anggota['bergabung_sejak'] }}
                                    </p>
                                    <button type="button" class="btn-ban-anggota">
                                        {{ $isBanned ? 'Unban' : 'Ban' }}
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <p id="anggota-empty-msg" style="display: none; padding: 1.5rem 1rem; font-size: 0.8125rem; color: #64748B;">
                    Tidak ada data anggota yang cocok.
                </p>
            </div>
        </main>
    </div>

    {{-- Modal Konfirmasi Ban --}}
    <div id="ban-anggota-modal" class="ban-modal-backdrop" role="dialog" aria-modal="true">
        <div class="ban-modal-card">
            <h2 id="ban-modal-title" style="margin: 0 0 0.45rem; font-size: 1rem; font-weight: 700; color: #1E293B;">Ban anggota?</h2>
            <p id="ban-modal-desc" style="margin: 0 0 1.15rem; font-size: 0.8125rem; color: #334155; line-height: 1.45;">
                Anggota tidak akan dapat meminjam buku selama diblokir.
            </p>
            <div style="display: flex; flex-direction: column; gap: 0.45rem;">
                <button id="btn-konfirmasi-ban" type="button" style="width: 100%; padding: 0.6rem; border: none; border-radius: 0.75rem; background: rgba(226, 230, 235, 0.85); color: #E04F44; font-size: 0.8125rem; font-weight: 600; cursor: pointer;">Ban</button>
                <button id="btn-batal-ban" type="button" style="width: 100%; padding: 0.6rem; border: none; border-radius: 0.75rem; background: rgba(226, 230, 235, 0.85); color: #1E293B; font-size: 0.8125rem; font-weight: 600; cursor: pointer;">Batal</button>
            </div>
        </div>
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

            const searchInput = document.getElementById('anggota-search-input');
            const emptyMsg = document.getElementById('anggota-empty-msg');
            const micBtn = document.getElementById('anggota-mic-btn');

            searchInput?.addEventListener('input', () => {
                const q = (searchInput.value || '').trim().toLowerCase();
                const rows = Array.from(document.querySelectorAll('#anggota-tbody .anggota-row'));
                let visible = 0;
                rows.forEach((row) => {
                    const match = !q || row.textContent.toLowerCase().includes(q);
                    row.style.display = match ? '' : 'none';
                    if (match) visible++;
                });
                if (emptyMsg) emptyMsg.style.display = visible === 0 ? 'block' : 'none';
            });

            micBtn?.addEventListener('click', () => searchInput?.focus());

            const banModal = document.getElementById('ban-anggota-modal');
            const banTitle = document.getElementById('ban-modal-title');
            const banDesc = document.getElementById('ban-modal-desc');
            const konfirmasiBanBtn = document.getElementById('btn-konfirmasi-ban');
            const batalBanBtn = document.getElementById('btn-batal-ban');

            let targetRow = null;

            document.getElementById('anggota-tbody')?.addEventListener('click', (e) => {
                const btn = e.target.closest('.btn-ban-anggota');
                if (!btn) return;
                targetRow = btn.closest('.anggota-row');
                const isBanned = targetRow?.dataset.banned === '1';

                if (banTitle) banTitle.textContent = isBanned ? 'Aktifkan kembali anggota?' : 'Ban anggota?';
                if (banDesc) {
                    banDesc.textContent = isBanned
                        ? 'Anggota akan dapat kembali meminjam buku.'
                        : 'Anggota tidak akan dapat meminjam buku selama diblokir.';
                }
                if (konfirmasiBanBtn) {
                    konfirmasiBanBtn.textContent = isBanned ? 'Unban' : 'Ban';
                    konfirmasiBanBtn.style.color = isBanned ? '#1E293B' : '#E04F44';
                }
                banModal?.classList.add('is-open');
            });

            konfirmasiBanBtn?.addEventListener('click', () => {
                if (targetRow) {
                    const currentlyBanned = targetRow.dataset.banned === '1';
                    const nextBanned = !currentlyBanned;
                    targetRow.dataset.banned = nextBanned ? '1' : '0';

                    const statusEl = targetRow.querySelector('.anggota-status-label');
                    const btnEl = targetRow.querySelector('.btn-ban-anggota');

                    if (statusEl) {
                        statusEl.textContent = nextBanned ? 'Diblokir' : 'Aktif';
                        statusEl.className = `anggota-status-label ${nextBanned ? 'anggota-status-diblokir' : 'anggota-status-aktif'}`;
                    }
                    if (btnEl) {
                        btnEl.textContent = nextBanned ? 'Unban' : 'Ban';
                    }
                }
                banModal?.classList.remove('is-open');
                targetRow = null;
            });

            batalBanBtn?.addEventListener('click', () => {
                banModal?.classList.remove('is-open');
                targetRow = null;
            });
        });
    </script>
</body>
</html>