@php
    $adminName = $adminName ?? 'Admin007';
    $activeNav = $activeNav ?? 'dashboard';
    $backUrl = $backUrl ?? url('/preview-pustakawan-dashboard');
    $pengaturanUrl = $pengaturanUrl ?? url('/preview-pustakawan-pengaturan');
    $dashboardUrl = $dashboardUrl ?? url('/preview-pustakawan-dashboard');
    $pinjamBukuUrl = $pinjamBukuUrl ?? url('/preview-pustakawan-pinjam-buku');
    $aktivitasUrl = $aktivitasUrl ?? url('/preview-pustakawan-aktivitas');

    $penulisItems = $penulisItems ?? [
        [
            'id' => 1,
            'nama' => 'Jane Austen',
            'negara' => 'Inggris',
            'books' => [
                ['judul' => 'Sense and Sensibility', 'stok' => 3],
                ['judul' => 'Persuasion', 'stok' => 2],
            ],
        ],
        [
            'id' => 2,
            'nama' => 'David Sheff',
            'negara' => 'Amerika',
            'books' => [
                ['judul' => 'Beautiful Boy', 'stok' => 3],
            ],
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>batabutu — Kelola Penulis</title>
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

        .penulis-title-group {
            display: inline-flex;
            align-items: center;
            gap: 0.9rem;
        }

        .penulis-search-box {
            position: relative;
            width: 100%;
            max-width: 18rem;
            margin-bottom: 2rem;
        }

        .penulis-search-input {
            width: 100%;
            padding: 0.5rem 2.25rem 0.5rem 2.25rem;
            border-radius: 9999px;
            border: none;
            background-color: #EFEFF1;
            color: #2C3E50;
            font-size: 0.8125rem;
            box-sizing: border-box;
        }

        .penulis-search-input::placeholder {
            color: #8E95A0;
        }

        .penulis-search-icon-left {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #64748B;
            pointer-events: none;
            display: inline-flex;
        }

        .penulis-mic-btn {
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

        .penulis-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .penulis-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 1rem;
            color: #2C3E50;
        }

        .penulis-table thead th {
            text-align: left;
            font-weight: 900;
            color: #1E293B;
            padding: 0.65rem 1rem 0.85rem;
            border-bottom: 1.5px solid var(--pustakawan-accent-border);
        }

        .penulis-table tbody tr {
            border-bottom: 1px solid var(--pustakawan-accent-row-border);
        }

        .penulis-table tbody td {
            padding: 1.35rem 1rem;
            vertical-align: top;
            font-weight: 500;
            color: #334155;
        }

        .penulis-sub-list {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #334155;
        }

        .penulis-action-group {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
        }

        .btn-ubah-penulis {
            padding: 0.42rem 1.2rem;
            border-radius: 9999px;
            border: none;
            background-color: #465362;
            color: #FFFFFF;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-ubah-penulis:hover {
            background-color: #384350;
        }

        .btn-hapus-penulis {
            padding: 0.4rem 1.1rem;
            border-radius: 9999px;
            border: 1px solid #D47A82;
            background-color: #FFFFFF;
            color: #C4525B;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-hapus-penulis:hover {
            background-color: #FFF5F5;
        }

        /* Modal Glassmorphism */
        .pustakawan-modal-backdrop {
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

        .pustakawan-modal-backdrop.is-open {
            display: flex;
        }

        .pustakawan-modal-card {
            width: 100%;
            max-width: 21rem;
            padding: 1.5rem 1.35rem 1.35rem;
            border-radius: 1.25rem;
            background-color: rgba(244, 246, 248, 0.88);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.75);
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.18);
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

                <div class="penulis-title-group">
                    <img src="{{ asset('images/doodle-kelola-penulis.png') }}" alt="Maskot Kelola Penulis" style="width: 3rem; height: 3rem; object-fit: contain; flex-shrink: 0;" onerror="this.style.display='none'">
                    <h1 style="margin: 0; font-size: 1.625rem; font-weight: 900; color: #2C3E50; line-height: 1.2;">Kelola Penulis</h1>
                </div>
            </div>

            <div class="penulis-search-box">
                <span class="penulis-search-icon-left" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 0.95rem; height: 0.95rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                </span>
                <input id="penulis-search-input" type="text" placeholder="Cari penulis" aria-label="Cari penulis" class="penulis-search-input focus:outline-none">
                <button id="penulis-mic-btn" type="button" aria-label="Pencarian suara" class="penulis-mic-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 0.95rem; height: 0.95rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                    </svg>
                </button>
            </div>

            <div class="penulis-table-wrap">
                <table class="penulis-table">
                    <thead>
                        <tr>
                            <th>Nama Penulis</th>
                            <th>Negara</th>
                            <th>Buku</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="penulis-tbody">
                        @foreach ($penulisItems as $penulis)
                            <tr class="penulis-row"
                                data-id="{{ $penulis['id'] ?? '' }}"
                                data-nama="{{ $penulis['nama'] }}"
                                data-negara="{{ $penulis['negara'] }}">
                                <td class="penulis-nama-cell">{{ $penulis['nama'] }}</td>
                                <td class="penulis-negara-cell">{{ $penulis['negara'] }}</td>
                                <td>
                                    <div class="penulis-sub-list">
                                        @foreach ($penulis['books'] as $b)
                                            <span>{{ $b['judul'] }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <div class="penulis-sub-list">
                                        @foreach ($penulis['books'] as $b)
                                            <span>{{ $b['stok'] }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <div class="penulis-action-group">
                                        <button type="button" class="btn-ubah-penulis">Ubah</button>
                                        <button type="button" class="btn-hapus-penulis">Hapus penulis</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <p id="penulis-empty-msg" style="display: none; padding: 1.5rem 1rem; font-size: 0.8125rem; color: #64748B;">
                    Tidak ada data penulis yang cocok.
                </p>
            </div>
        </main>
    </div>

    {{-- Modal Edit Penulis --}}
    <div id="edit-penulis-modal" class="pustakawan-modal-backdrop" role="dialog" aria-modal="true">
        <div class="pustakawan-modal-card">
            <h2 style="margin: 0 0 0.9rem; font-size: 1rem; font-weight: 700; color: #1E293B; text-align: center;">Ubah Penulis</h2>
            <form id="form-edit-penulis" method="POST" action="">
                @csrf
                @method('PUT')
                <div style="display: flex; flex-direction: column; gap: 0.65rem; margin-bottom: 1.1rem;">
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #334155; margin-bottom: 0.25rem;">Nama Penulis</label>
                        <input id="edit-penulis-nama" name="nama" type="text" required style="width: 100%; padding: 0.45rem 0.75rem; border-radius: 0.5rem; border: 1px solid #CBD5E1; background: #FFFFFF; font-size: 0.8125rem; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #334155; margin-bottom: 0.25rem;">Negara</label>
                        <input id="edit-penulis-negara" name="negara" type="text" style="width: 100%; padding: 0.45rem 0.75rem; border-radius: 0.5rem; border: 1px solid #CBD5E1; background: #FFFFFF; font-size: 0.8125rem; box-sizing: border-box;">
                    </div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.45rem;">
                    <button id="btn-simpan-penulis" type="submit" style="width: 100%; padding: 0.6rem; border: none; border-radius: 0.75rem; background: #465362; color: #FFFFFF; font-size: 0.8125rem; font-weight: 600; cursor: pointer;">Simpan</button>
                    <button id="btn-batal-edit-penulis" type="button" style="width: 100%; padding: 0.6rem; border: none; border-radius: 0.75rem; background: rgba(226, 230, 235, 0.85); color: #1E293B; font-size: 0.8125rem; font-weight: 600; cursor: pointer;">Batal</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Hapus Penulis --}}
    <div id="hapus-penulis-modal" class="pustakawan-modal-backdrop" role="dialog" aria-modal="true">
        <div class="pustakawan-modal-card" style="text-align: center;">
            <h2 style="margin: 0 0 0.45rem; font-size: 1rem; font-weight: 700; color: #1E293B;">Hapus penulis?</h2>
            <p id="hapus-penulis-desc" style="margin: 0 0 1.15rem; font-size: 0.8125rem; color: #334155;">Data penulis akan dihapus dari daftar.</p>
            <form id="form-hapus-penulis" method="POST" action="">
                @csrf
                @method('DELETE')
                <div style="display: flex; flex-direction: column; gap: 0.45rem;">
                    <button id="btn-konfirmasi-hapus-penulis" type="submit" style="width: 100%; padding: 0.6rem; border: none; border-radius: 0.75rem; background: rgba(226, 230, 235, 0.85); color: #E04F44; font-size: 0.8125rem; font-weight: 600; cursor: pointer;">Hapus</button>
                    <button id="btn-batal-hapus-penulis" type="button" style="width: 100%; padding: 0.6rem; border: none; border-radius: 0.75rem; background: rgba(226, 230, 235, 0.85); color: #1E293B; font-size: 0.8125rem; font-weight: 600; cursor: pointer;">Batal</button>
                </div>
            </form>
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

            const searchInput = document.getElementById('penulis-search-input');
            const emptyMsg = document.getElementById('penulis-empty-msg');
            const micBtn = document.getElementById('penulis-mic-btn');

            function refreshFilter() {
                const q = (searchInput?.value || '').trim().toLowerCase();
                const rows = Array.from(document.querySelectorAll('#penulis-tbody .penulis-row'));
                let visible = 0;
                rows.forEach((row) => {
                    const match = !q || row.textContent.toLowerCase().includes(q);
                    row.style.display = match ? '' : 'none';
                    if (match) visible++;
                });
                if (emptyMsg) emptyMsg.style.display = visible === 0 ? 'block' : 'none';
            }

            searchInput?.addEventListener('input', refreshFilter);
            micBtn?.addEventListener('click', () => searchInput?.focus());

            const editModal = document.getElementById('edit-penulis-modal');
            const formEdit = document.getElementById('form-edit-penulis');
            const editNama = document.getElementById('edit-penulis-nama');
            const editNegara = document.getElementById('edit-penulis-negara');
            const batalEditBtn = document.getElementById('btn-batal-edit-penulis');

            const hapusModal = document.getElementById('hapus-penulis-modal');
            const formHapus = document.getElementById('form-hapus-penulis');
            const hapusDesc = document.getElementById('hapus-penulis-desc');
            const batalHapusBtn = document.getElementById('btn-batal-hapus-penulis');

            document.getElementById('penulis-tbody')?.addEventListener('click', (e) => {
                const row = e.target.closest('.penulis-row');
                if (!row) return;
                const penulisId = row.dataset.id;

                if (e.target.closest('.btn-ubah-penulis')) {
                    if (editNama) editNama.value = row.dataset.nama || '';
                    if (editNegara) editNegara.value = row.dataset.negara || '';
                    if (formEdit && penulisId) {
                        formEdit.action = `{{ url('/admin/penulis') }}/${penulisId}`;
                    }
                    editModal?.classList.add('is-open');
                }

                if (e.target.closest('.btn-hapus-penulis')) {
                    if (hapusDesc) {
                        hapusDesc.textContent = `Data penulis "${row.dataset.nama}" akan dihapus permanen dari sistem.`;
                    }
                    if (formHapus && penulisId) {
                        formHapus.action = `{{ url('/admin/penulis') }}/${penulisId}`;
                    }
                    hapusModal?.classList.add('is-open');
                }
            });

            batalEditBtn?.addEventListener('click', () => editModal?.classList.remove('is-open'));
            editModal?.addEventListener('click', (e) => {
                if (e.target === editModal) editModal.classList.remove('is-open');
            });

            batalHapusBtn?.addEventListener('click', () => hapusModal?.classList.remove('is-open'));
            hapusModal?.addEventListener('click', (e) => {
                if (e.target === hapusModal) hapusModal.classList.remove('is-open');
            });
        });
    </script>
</body>
</html>