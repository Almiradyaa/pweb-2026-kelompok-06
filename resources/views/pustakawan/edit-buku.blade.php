@php
    $adminName = $adminName ?? 'Admin007';
    $activeNav = $activeNav ?? 'dashboard';
    $backUrl = $backUrl ?? url('/preview-pustakawan-dashboard');
    $updateAction = $updateAction ?? url('/preview-pustakawan-dashboard');
    $deleteAction = $deleteAction ?? url('/preview-pustakawan-dashboard');
    $pengaturanUrl = $pengaturanUrl ?? url('/preview-pustakawan-pengaturan');
    $dashboardUrl = $dashboardUrl ?? url('/preview-pustakawan-dashboard');
    $pinjamBukuUrl = $pinjamBukuUrl ?? url('/preview-pustakawan-pinjam-buku');
    $aktivitasUrl = $aktivitasUrl ?? url('/preview-pustakawan-aktivitas');

    $coverUrl = $coverUrl ?? asset('images/book-5.png');
    $defaultJudul = $defaultJudul ?? 'Persuasion';
    $defaultPenulis = $defaultPenulis ?? 'Jane Austen';
    $defaultKategori = $defaultKategori ?? 'Fiksi';
    $defaultTahun = $defaultTahun ?? '1818';
    $defaultStok = $defaultStok ?? 3;
    $defaultSinopsis = $defaultSinopsis ?? 'Persuasion mengisahkan Anne Elliot, seorang wanita yang delapan tahun lalu dibujuk keluarganya untuk memutuskan pertunangan dengan Frederick Wentworth karena status sosialnya yang rendah. Ketika Wentworth kembali sebagai kapten angkatan laut yang kaya raya dan sukses, pertemuan tak terduga mereka membangkitkan kembali cinta lama, memberi Anne kesempatan kedua untuk memperjuangkan kebahagiaannya sendiri tanpa terpengaruh tekanan orang lain.';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>batabutu — Edit Buku</title>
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
            margin-bottom: 2.25rem;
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

        .edit-buku-grid {
            display: flex;
            gap: 2.25rem;
            align-items: flex-start;
            max-width: 60rem;
            margin: 0 auto;
        }

        .edit-buku-left {
            width: 11.5rem;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .edit-buku-cover-frame {
            width: 100%;
            aspect-ratio: 2 / 3;
            background-color: #F8FAFC;
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .edit-buku-cover-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .edit-buku-asset-card {
            width: 100%;
            margin-top: 1.5rem;
            padding: 0.85rem 1rem;
            border-radius: 0.75rem;
            border: 1px solid var(--pustakawan-accent-border);
            background-color: #FFFFFF;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            box-sizing: border-box;
        }

        .edit-buku-asset-link {
            border: none;
            background: transparent;
            color: #2C3E50;
            font-size: 0.75rem;
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 2px;
            cursor: pointer;
        }

        .edit-buku-right {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 1.15rem;
        }

        .edit-buku-meta-card {
            width: 100%;
            padding: 0.9rem 1.25rem;
            border-radius: 0.85rem;
            border: 1px solid var(--pustakawan-accent-border);
            background-color: #FFFFFF;
            text-align: center;
            box-sizing: border-box;
        }

        .edit-buku-edit-pencil {
            border: none;
            background: transparent;
            color: #D6B482;
            cursor: pointer;
            padding: 0;
            margin-bottom: 0.15rem;
            display: inline-flex;
        }

        .edit-buku-title-input {
            width: 100%;
            border: none;
            background: transparent;
            text-align: center;
            font-size: 0.9375rem;
            font-weight: 800;
            color: #1E293B;
        }

        .edit-buku-author-input {
            width: 100%;
            border: none;
            background: transparent;
            text-align: center;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #334155;
            margin-top: 0.15rem;
        }

        .kategori-picker-wrap {
            position: relative;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            margin-top: 0.25rem;
        }

        .kategori-trigger-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            border: none;
            background: transparent;
            color: #93C5FD;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
            padding: 0.15rem 0.35rem;
        }

        .kategori-popover-menu {
            display: none;
            position: absolute;
            top: calc(100% + 0.35rem);
            left: 50%;
            transform: translateX(-50%);
            z-index: 30;
            min-width: 12rem;
            padding: 0.4rem 0;
            border-radius: 0.65rem;
            background-color: #FFFFFF;
            border: 1px solid #E2E8F0;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
            text-align: left;
        }

        .kategori-popover-menu.is-open {
            display: block;
        }

        .kategori-option-btn {
            display: block;
            width: 100%;
            padding: 0.65rem 1.15rem;
            border: none;
            background: transparent;
            color: #475569;
            font-size: 0.9375rem;
            font-weight: 500;
            text-align: left;
            cursor: pointer;
            box-sizing: border-box;
        }

        .kategori-option-btn:hover {
            background-color: #F1F5F9;
        }

        .kategori-option-btn.is-selected {
            background-color: #465362;
            color: #FFFFFF;
        }

        .edit-buku-detail-card {
            width: 100%;
            padding: 1.15rem 1.35rem;
            border-radius: 0.85rem;
            border: 1px solid var(--pustakawan-accent-border);
            background-color: #FFFFFF;
            box-sizing: border-box;
        }

        .edit-buku-row-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 0.85rem;
        }

        .edit-buku-year-wrap {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #334155;
        }

        .edit-buku-year-input {
            width: 4.25rem;
            border: none;
            background: transparent;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #334155;
            padding: 0;
        }

        .edit-buku-stock-wrap {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #334155;
        }

        .stock-step-btn {
            border: none;
            background: transparent;
            color: #334155;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            padding: 0 0.2rem;
        }

        .stock-badge-circle {
            width: 1.65rem;
            height: 1.65rem;
            border-radius: 9999px;
            background-color: var(--pustakawan-accent);
            color: #FFFFFF;
            font-size: 0.8125rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .edit-buku-synopsis-label {
            font-size: 0.8125rem;
            font-weight: 700;
            color: #334155;
            display: block;
            margin-bottom: 0.25rem;
        }

        .edit-buku-synopsis-area {
            width: 100%;
            min-height: 7.5rem;
            border: none;
            background: transparent;
            resize: vertical;
            font-size: 0.8125rem;
            line-height: 1.55;
            color: #334155;
            padding: 0;
            box-sizing: border-box;
        }

        .edit-buku-actions {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            margin-top: 0.25rem;
        }

        .btn-ubah-buku {
            padding: 0.55rem 1.6rem;
            border-radius: 9999px;
            border: none;
            background-color: #465362;
            color: #FFFFFF;
            font-size: 0.8125rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-ubah-buku:hover {
            background-color: #384350;
        }

        .btn-hapus-buku {
            padding: 0.52rem 1.45rem;
            border-radius: 9999px;
            border: 1px solid #D47A82;
            background-color: #FFFFFF;
            color: #C4525B;
            font-size: 0.8125rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-hapus-buku:hover {
            background-color: #FFF5F5;
        }

        /* Modal Glassmorphism Hapus Buku */
        .hapus-modal-backdrop {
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

        .hapus-modal-backdrop.is-open {
            display: flex;
        }

        .hapus-modal-card {
            width: 100%;
            max-width: 18.5rem;
            padding: 1.5rem 1.35rem 1.35rem;
            border-radius: 1.25rem;
            background-color: rgba(244, 246, 248, 0.82);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.72);
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.18);
            text-align: center;
        }

        .hapus-modal-title {
            margin: 0 0 0.5rem;
            font-size: 1rem;
            font-weight: 700;
            color: #1E293B;
        }

        .hapus-modal-desc {
            margin: 0 0 1.25rem;
            font-size: 0.8125rem;
            line-height: 1.45;
            color: #334155;
        }

        .hapus-modal-btn-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .hapus-modal-confirm-btn {
            width: 100%;
            padding: 0.65rem 1rem;
            border: none;
            border-radius: 0.75rem;
            background-color: rgba(226, 230, 235, 0.78);
            color: #E04F44;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
        }

        .hapus-modal-confirm-btn:hover {
            background-color: rgba(215, 220, 226, 0.92);
        }

        .hapus-modal-cancel-btn {
            width: 100%;
            padding: 0.65rem 1rem;
            border: none;
            border-radius: 0.75rem;
            background-color: rgba(226, 230, 235, 0.78);
            color: #1E293B;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
        }

        .hapus-modal-cancel-btn:hover {
            background-color: rgba(215, 220, 226, 0.92);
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
            .edit-buku-grid {
                flex-direction: column;
                align-items: center;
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

        {{-- Konten Utama Edit Buku --}}
        <main class="pustakawan-main">
            <div class="pustakawan-topbar">
                <a href="{{ $backUrl }}" aria-label="Kembali" class="pustakawan-back-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 1.25rem; height: 1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>

                <div style="display: inline-flex; align-items: center; gap: 0.9rem;">
                    <img
                        src="{{ asset('images/doodle-edit-buku.png') }}"
                        alt="Maskot Edit Buku"
                        style="width: 3rem; height: 3rem; object-fit: contain; flex-shrink: 0; display: block;"
                        onerror="this.style.display='none'"
                    >
                    <h1 style="margin: 0; font-size: 1.625rem; font-weight: 900; color: #2C3E50; line-height: 1.2;">
                        Edit Buku
                    </h1>
                </div>
            </div>

            <form id="edit-buku-form" method="POST" action="{{ $updateAction }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="edit-buku-grid">
                    {{-- Kolom Kiri: Sampul & Aksi Sampul/PDF --}}
                    <div class="edit-buku-left">
                        <div class="edit-buku-cover-frame">
                            <img
                                id="book-cover-preview"
                                src="{{ $coverUrl }}"
                                alt="Sampul Buku"
                                onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 200 300%22><rect width=%22200%22 height=%22300%22 fill=%22%23F1F5F9%22/><text x=%22100%22 y=%22155%22 font-size=%2214%22 text-anchor=%22middle%22 fill=%22%2364748B%22>Sampul Buku</text></svg>'"
                            >
                        </div>

                        <input id="cover-file-input" name="cover" type="file" accept="image/*" style="display: none;">
                        <input id="pdf-file-input" name="pdf_file" type="file" accept="application/pdf" style="display: none;">

                        <div class="edit-buku-asset-card">
                            <button id="btn-edit-sampul" type="button" class="edit-buku-asset-link">
                                Edit sampul
                            </button>
                            <button id="btn-edit-pdf" type="button" class="edit-buku-asset-link">
                                Edit PDF
                            </button>
                            <span id="pdf-selected-name" style="font-size: 0.6875rem; color: #64748B; word-break: break-all;"></span>
                        </div>
                    </div>

                    {{-- Kolom Kanan: Info Buku, Detail & Tombol --}}
                    <div class="edit-buku-right">
                        <div class="edit-buku-meta-card">
                            <button type="button" aria-label="Edit judul buku" onclick="document.getElementById('book-title-input')?.focus()" class="edit-buku-edit-pencil">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width: 0.9rem; height: 0.9rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                            </button>

                            <input
                                id="book-title-input"
                                name="title"
                                type="text"
                                required
                                value="{{ $defaultJudul }}"
                                class="edit-buku-title-input focus:outline-none"
                            >

                            <input
                                id="book-author-input"
                                name="author"
                                type="text"
                                required
                                value="{{ $defaultPenulis }}"
                                class="edit-buku-author-input focus:outline-none"
                            >

                            <div class="kategori-picker-wrap">
                                <input type="hidden" id="book-category-input" name="category" value="{{ $defaultKategori }}">
                                <button id="btn-kategori-toggle" type="button" class="kategori-trigger-btn" aria-expanded="false">
                                    <span id="book-category-label">{{ $defaultKategori }}</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" style="width: 0.95rem; height: 0.95rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <div id="kategori-popover" class="kategori-popover-menu" role="listbox" aria-label="Pilih kategori buku">
                                    @foreach (['Anak', 'Non-fiksi', 'Fiksi'] as $opsiKategori)
                                        <button
                                            type="button"
                                            data-category-value="{{ $opsiKategori }}"
                                            class="kategori-option-btn {{ $defaultKategori === $opsiKategori ? 'is-selected' : '' }}"
                                        >
                                            {{ $opsiKategori }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="edit-buku-detail-card">
                            <div class="edit-buku-row-top">
                                <label class="edit-buku-year-wrap">
                                    <span>Tahun rilis:</span>
                                    <input
                                        name="release_year"
                                        type="text"
                                        value="{{ $defaultTahun }}"
                                        class="edit-buku-year-input focus:outline-none"
                                    >
                                </label>

                                <div class="edit-buku-stock-wrap">
                                    <span>Stok:</span>
                                    <button id="btn-stock-minus" type="button" aria-label="Kurangi stok" class="stock-step-btn">&minus;</button>
                                    <span id="stock-display-badge" class="stock-badge-circle">{{ $defaultStok }}</span>
                                    <input id="stock-hidden-input" name="stock" type="hidden" value="{{ $defaultStok }}">
                                    <button id="btn-stock-plus" type="button" aria-label="Tambah stok" class="stock-step-btn">+</button>
                                </div>
                            </div>

                            <label for="book-synopsis-input" class="edit-buku-synopsis-label">Sinopsis:</label>
                            <textarea
                                id="book-synopsis-input"
                                name="synopsis"
                                class="edit-buku-synopsis-area focus:outline-none"
                            >{{ $defaultSinopsis }}</textarea>
                        </div>

                        <div class="edit-buku-actions">
                            <button type="submit" class="btn-ubah-buku">
                                Ubah
                            </button>
                            <button id="btn-open-hapus-modal" type="button" class="btn-hapus-buku">
                                Hapus buku
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </main>
    </div>

    {{-- Form Hapus Buku Tersembunyi --}}
    <form id="hapus-buku-form" method="POST" action="{{ $deleteAction }}" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    {{-- Modal Konfirmasi Hapus Buku (Glassmorphism) --}}
    <div id="hapus-buku-modal" class="hapus-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="hapus-modal-title">
        <div class="hapus-modal-card">
            <h2 id="hapus-modal-title" class="hapus-modal-title">Hapus buku?</h2>
            <p class="hapus-modal-desc">
                Buku akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="hapus-modal-btn-group">
                <button id="btn-confirm-hapus" type="button" class="hapus-modal-confirm-btn">
                    Hapus
                </button>
                <button id="btn-cancel-hapus" type="button" class="hapus-modal-cancel-btn">
                    Batal
                </button>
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

            const coverBtn = document.getElementById('btn-edit-sampul');
            const coverInput = document.getElementById('cover-file-input');
            const coverPreview = document.getElementById('book-cover-preview');

            const pdfBtn = document.getElementById('btn-edit-pdf');
            const pdfInput = document.getElementById('pdf-file-input');
            const pdfNameEl = document.getElementById('pdf-selected-name');

            const minusBtn = document.getElementById('btn-stock-minus');
            const plusBtn = document.getElementById('btn-stock-plus');
            const stockBadge = document.getElementById('stock-display-badge');
            const stockHidden = document.getElementById('stock-hidden-input');

            const editForm = document.getElementById('edit-buku-form');
            const hapusForm = document.getElementById('hapus-buku-form');

            const openHapusBtn = document.getElementById('btn-open-hapus-modal');
            const hapusModal = document.getElementById('hapus-buku-modal');
            const confirmHapusBtn = document.getElementById('btn-confirm-hapus');
            const cancelHapusBtn = document.getElementById('btn-cancel-hapus');

            const catToggle = document.getElementById('btn-kategori-toggle');
            const catPopover = document.getElementById('kategori-popover');
            const catLabel = document.getElementById('book-category-label');
            const catInput = document.getElementById('book-category-input');
            const catOptions = Array.from(document.querySelectorAll('.kategori-option-btn'));

            catToggle?.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = catPopover?.classList.toggle('is-open');
                catToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            catOptions.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const val = btn.dataset.categoryValue || 'Fiksi';
                    if (catInput) catInput.value = val;
                    if (catLabel) catLabel.textContent = val;
                    catOptions.forEach((item) => item.classList.remove('is-selected'));
                    btn.classList.add('is-selected');
                    catPopover?.classList.remove('is-open');
                    catToggle?.setAttribute('aria-expanded', 'false');
                });
            });

            document.addEventListener('click', (e) => {
                if (!catPopover?.contains(e.target) && e.target !== catToggle) {
                    catPopover?.classList.remove('is-open');
                    catToggle?.setAttribute('aria-expanded', 'false');
                }
            });

            coverBtn?.addEventListener('click', () => coverInput?.click());
            coverInput?.addEventListener('change', (e) => {
                const file = e.target.files?.[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = (ev) => {
                    if (ev.target?.result && coverPreview) {
                        coverPreview.src = ev.target.result;
                    }
                };
                reader.readAsDataURL(file);
            });

            pdfBtn?.addEventListener('click', () => pdfInput?.click());
            pdfInput?.addEventListener('change', (e) => {
                const file = e.target.files?.[0];
                if (pdfNameEl) {
                    pdfNameEl.textContent = file ? file.name : '';
                }
            });

            let currentStock = parseInt(stockHidden?.value || '1', 10) || 1;
            function syncStock(val) {
                currentStock = Math.max(0, val);
                if (stockBadge) stockBadge.textContent = currentStock;
                if (stockHidden) stockHidden.value = currentStock;
            }

            minusBtn?.addEventListener('click', () => syncStock(currentStock - 1));
            plusBtn?.addEventListener('click', () => syncStock(currentStock + 1));

            openHapusBtn?.addEventListener('click', () => {
                hapusModal?.classList.add('is-open');
            });

            cancelHapusBtn?.addEventListener('click', () => {
                hapusModal?.classList.remove('is-open');
            });

            hapusModal?.addEventListener('click', (e) => {
                if (e.target === hapusModal) {
                    hapusModal.classList.remove('is-open');
                }
            });

            confirmHapusBtn?.addEventListener('click', () => {
                const action = hapusForm?.getAttribute('action') || '';
                if (action.includes('/preview-')) {
                    window.location.href = action;
                    return;
                }
                hapusForm?.submit();
            });

            editForm?.addEventListener('submit', (e) => {
                const action = editForm.getAttribute('action') || '';
                if (action.includes('/preview-')) {
                    e.preventDefault();
                    window.location.href = action;
                }
            });
        });
    </script>
</body>
</html>