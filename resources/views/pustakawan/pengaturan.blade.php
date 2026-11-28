@php
    $backUrl = $backUrl ?? url('/preview-pustakawan-verifikasi');
    $ubahProfilUrl = $ubahProfilUrl ?? url('/preview-pustakawan-ubah-profil');
    $ubahEmailUrl = $ubahEmailUrl ?? url('/preview-pustakawan-ubah-email');
    $ubahSandiUrl = $ubahSandiUrl ?? url('/preview-pustakawan-ubah-kata-sandi');
    $hapusAkunUrl = $hapusAkunUrl ?? url('/preview-pustakawan-hapus-akun');
    $logoutUrl = $logoutUrl ?? url('/preview-landing');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>batabutu — Pengaturan Pustakawan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .settings-center-wrap {
            position: relative;
            width: 100%;
            max-width: 28rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .settings-actions-stack {
            width: 100%;
            max-width: 28rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.875rem;
        }

        .settings-pill-primary {
            display: block;
            width: 100%;
            padding: 0.625rem 1.5rem;
            border-radius: 9999px;
            border: none;
            background-color: #465362;
            color: #FFFFFF;
            font-size: 0.875rem;
            font-weight: 500;
            line-height: 1.25rem;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            box-sizing: border-box;
        }

        .settings-pill-primary:hover {
            background-color: #384350;
        }

        .settings-pill-logout {
            display: block;
            width: 100%;
            padding: 0.625rem 1.5rem;
            border-radius: 9999px;
            border: 1px solid #D8B584;
            background-color: #FFFFFF;
            color: #C96A5B;
            font-size: 0.875rem;
            font-weight: 500;
            line-height: 1.25rem;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            box-sizing: border-box;
        }

        .settings-pill-logout:hover {
            background-color: #FAF9F6;
        }

        .settings-delete-link {
            display: inline-block;
            margin-top: 0.25rem;
            border: none;
            background: transparent;
            color: #C96A5B;
            font-size: 0.75rem;
            font-weight: 500;
            text-decoration: underline;
            text-underline-offset: 2px;
            cursor: pointer;
        }

        /* Kapsul Toast Feedback di Tengah */
        .glass-feedback-pill {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 40;
            width: 100%;
            max-width: 19.5rem;
            padding: 1.05rem 1.35rem;
            border-radius: 9999px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.88) 0%, rgba(226, 232, 240, 0.82) 100%);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow: 0 12px 30px rgba(44, 62, 80, 0.16);
            color: #0F172A;
            font-size: 0.875rem;
            font-weight: 600;
            text-align: left;
            box-sizing: border-box;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .glass-feedback-pill.is-visible {
            opacity: 1;
        }

        /* Dialog Konfirmasi Kaca Buram (Keluar) */
        .glass-overlay-layer {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.08);
        }

        .glass-overlay-layer.is-open {
            display: flex;
        }

        .glass-confirm-card {
            width: 100%;
            max-width: 19.5rem;
            padding: 1.25rem 1.25rem 1.15rem;
            border-radius: 1.75rem;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.88) 0%, rgba(226, 232, 240, 0.82) 100%);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow: 0 12px 32px rgba(44, 62, 80, 0.16);
            text-align: left;
            box-sizing: border-box;
        }

        .glass-confirm-title {
            margin: 0;
            font-size: 0.9375rem;
            font-weight: 700;
            color: #1E293B;
        }

        .glass-confirm-desc {
            margin: 0.5rem 0 1.1rem;
            font-size: 0.875rem;
            font-weight: 400;
            color: #1E293B;
            line-height: 1.4;
        }

        .glass-confirm-actions {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .glass-btn-danger {
            display: block;
            width: 100%;
            padding: 0.625rem 1rem;
            border-radius: 9999px;
            border: none;
            background: rgba(148, 163, 184, 0.24);
            color: #E11D48;
            font-size: 0.875rem;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            box-sizing: border-box;
        }

        .glass-btn-danger:hover {
            background: rgba(148, 163, 184, 0.34);
        }

        .glass-btn-cancel {
            display: block;
            width: 100%;
            padding: 0.625rem 1rem;
            border-radius: 9999px;
            border: none;
            background: rgba(148, 163, 184, 0.22);
            color: #0F172A;
            font-size: 0.875rem;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            box-sizing: border-box;
        }

        .glass-btn-cancel:hover {
            background: rgba(148, 163, 184, 0.32);
        }
    </style>
</head>
<body class="min-h-screen bg-white text-[#2C3E50] antialiased overflow-x-hidden flex flex-col">
    {{-- Pita Pola Titik Atas --}}
    <div class="w-full shrink-0">
        <img
            src="{{ asset('images/Pita.png') }}"
            alt="Pita Hiasan Atas"
            class="w-full h-11 object-cover block"
            onerror="this.style.display='none'"
        >
    </div>

    {{-- Header Kembali & Judul Pengaturan --}}
    <header class="w-full max-w-5xl mx-auto px-6 sm:px-10 pt-8">
        <div class="relative flex items-center justify-center min-h-12">
            <a
                href="{{ $backUrl }}"
                aria-label="Kembali"
                class="absolute left-0 p-2 -ml-2 text-[#2C3E50] hover:text-slate-600 transition"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" style="width: 1.25rem; height: 1.25rem;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>

            <div class="flex items-center gap-3.5">
                <img
                    src="{{ asset('images/doodle-pengaturan.png') }}"
                    alt="Maskot Pengaturan"
                    class="w-11 h-11 object-contain shrink-0"
                    onerror="this.style.display='none'"
                >
                <h1 class="text-xl sm:text-2xl font-bold text-[#2C3E50]">
                    Pengaturan
                </h1>
            </div>
        </div>
    </header>

    {{-- Daftar Tombol Aksi + Kapsul Feedback --}}
    <main class="flex-1 w-full flex flex-col items-center justify-center px-4 pt-1 sm:pt-6 pb-10">
        <div class="settings-center-wrap">
            <div class="settings-actions-stack">
                <a href="{{ $ubahProfilUrl }}" class="settings-pill-primary transition">
                    Ubah profil
                </a>

                <a href="{{ $ubahEmailUrl }}" class="settings-pill-primary transition">
                    Ubah email
                </a>

                <a href="{{ $ubahSandiUrl }}" class="settings-pill-primary transition">
                    Ubah kata sandi
                </a>

                <button
                    id="btn-open-logout"
                    type="button"
                    class="settings-pill-logout transition"
                >
                    Keluar
                </button>

                <a href="{{ $hapusAkunUrl }}" class="settings-delete-link transition">
                    Hapus akun
                </a>
            </div>

            {{-- Kapsul Toast Feedback --}}
            <div id="glass-feedback-toast" class="glass-feedback-pill" role="status" aria-live="polite">
                Berhasil mengubah email.
            </div>
        </div>
    </main>

    {{-- Dialog Konfirmasi Kaca Buram (Keluar) --}}
    <div id="glass-logout-overlay" class="glass-overlay-layer" role="dialog" aria-modal="true" aria-labelledby="logout-modal-title">
        <div class="glass-confirm-card">
            <h2 id="logout-modal-title" class="glass-confirm-title">Keluar?</h2>
            <p class="glass-confirm-desc">Yakin ingin keluar?</p>
            <div class="glass-confirm-actions">
                <a href="{{ $logoutUrl }}" class="glass-btn-danger">
                    Ya
                </a>
                <button id="logout-modal-cancel" type="button" class="glass-btn-cancel">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const logoutOverlay = document.getElementById('glass-logout-overlay');
            const openLogoutBtn = document.getElementById('btn-open-logout');
            const cancelLogoutBtn = document.getElementById('logout-modal-cancel');
            const toastEl = document.getElementById('glass-feedback-toast');

            function openLogoutDialog() {
                logoutOverlay?.classList.add('is-open');
            }

            function closeLogoutDialog() {
                logoutOverlay?.classList.remove('is-open');
            }

            openLogoutBtn?.addEventListener('click', openLogoutDialog);
            cancelLogoutBtn?.addEventListener('click', closeLogoutDialog);

            logoutOverlay?.addEventListener('click', (e) => {
                if (e.target === logoutOverlay) closeLogoutDialog();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeLogoutDialog();
            });

            const params = new URLSearchParams(window.location.search);
            const feedbackKey = params.get('feedback');
            const feedbackMessages = {
                email: 'Berhasil mengubah email.',
                profil: 'Berhasil mengubah profil.',
                sandi: 'Berhasil mengubah kata sandi.',
            };

            if (feedbackKey && toastEl) {
                toastEl.textContent = feedbackMessages[feedbackKey] || feedbackKey;
                toastEl.classList.add('is-visible');
                setTimeout(() => {
                    toastEl.classList.remove('is-visible');
                }, 2600);
            }
        });
    </script>
</body>
</html>