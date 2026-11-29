@php
    $backUrl = $backUrl ?? url('/preview-pustakawan-pengaturan');
    $deleteAction = $deleteAction ?? url('/preview-landing');
    $userName = $userName ?? 'Emma';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>batabutu — Hapus Akun Pustakawan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .delete-form-stack {
            width: 100%;
            max-width: 28rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .delete-greeting {
            width: 100%;
            margin: 1 0 1rem;
            font-size: 0.9rem;
            font-weight: 700;
            color: #1E293B;
            text-align: left;
        }

        .pill-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .pill-input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #D8B584;
            pointer-events: none;
            display: inline-flex;
            align-items: center;
        }

        .pill-text-input {
            width: 100%;
            padding: 0.625rem 1rem 0.625rem 2.75rem;
            border-radius: 9999px;
            border: 1px solid #C8A064;
            background-color: #FFFFFF;
            color: #2C3E50;
            font-size: 0.875rem;
            line-height: 1.25rem;
            box-sizing: border-box;
        }

        .pill-text-input::placeholder {
            color: #C8C0B4;
        }

        .delete-submit-btn {
            width: 100%;
            padding: 0.625rem 1.5rem;
            border-radius: 9999px;
            border: none;
            background-color: #C4525B;
            color: #FFFFFF;
            font-size: 0.875rem;
            font-weight: 600;
            line-height: 1.25rem;
            cursor: pointer;
            box-sizing: border-box;
        }

        .delete-submit-btn:hover {
            background-color: #B0444D;
        }

        /* Dialog Konfirmasi Kaca Buram (Glassmorphism) */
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
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.88) 0%, rgba(244, 246, 248, 0.8) 100%);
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

    {{-- Header Kembali & Judul Hapus Akun --}}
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
                    src="{{ asset('images/doodle-hapus-akun.png') }}"
                    alt="Maskot Hapus Akun"
                    class="w-11 h-11 object-contain shrink-0"
                    onerror="this.style.display='none'"
                >
                <h1 class="text-xl sm:text-2xl font-bold text-[#2C3E50]">
                    Hapus Akun
                </h1>
            </div>
        </div>
    </header>

    {{-- Konten Tengah Form Konfirmasi Kata Sandi --}}
    <main class="flex-1 w-full flex flex-col items-center justify-center px-4 pb-16">
        <div class="delete-form-stack">
            <p class="delete-greeting">
                Sedih untuk melihatmu pergi, {{ $userName }}.
            </p>

            <form id="delete-account-form" method="POST" action="{{ $deleteAction }}" class="w-full space-y-3.5">
                @csrf
                <div class="pill-input-wrap">
                    <span class="pill-input-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width: 1rem; height: 1rem;" viewBox="0 0 24 24" fill="currentColor">
                            <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 00-5.25 5.25v3a3 3 0 00-3 3v6.75a3 3 0 003 3h10.5a3 3 0 003-3v-6.75a3 3 0 00-3-3v-3c0-2.9-2.35-5.25-5.25-5.25zm3.75 8.25v-3a3.75 3.75 0 10-7.5 0v3h7.5z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <input
                        id="delete-confirm-password"
                        name="password"
                        type="password"
                        required
                        placeholder="Konfirmasi kata sandi*"
                        class="pill-text-input focus:outline-none focus:ring-2 focus:ring-[#D8B584]/50 transition"
                    >
                </div>

                <button type="submit" class="delete-submit-btn transition">
                    Lanjut
                </button>
            </form>

            <p id="delete-account-feedback" class="hidden mt-3 text-xs font-medium text-[#C96A5B]"></p>
        </div>
    </main>

    {{-- Dialog Konfirmasi Akhir Kaca Buram --}}
    <div id="delete-confirm-overlay" class="glass-overlay-layer" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
        <div class="glass-confirm-card">
            <h2 id="delete-modal-title" class="glass-confirm-title">Hapus akun</h2>
            <p class="glass-confirm-desc">Hapus akun? Tindakan ini tidak dapat dipulihkan.</p>
            <div class="glass-confirm-actions">
                <button id="delete-confirm-yes" type="button" class="glass-btn-danger">
                    Ya
                </button>
                <button id="delete-confirm-cancel" type="button" class="glass-btn-cancel">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('delete-account-form');
            const passwordInput = document.getElementById('delete-confirm-password');
            const feedback = document.getElementById('delete-account-feedback');
            const overlay = document.getElementById('delete-confirm-overlay');
            const yesBtn = document.getElementById('delete-confirm-yes');
            const cancelBtn = document.getElementById('delete-confirm-cancel');

            form?.addEventListener('submit', (e) => {
                if (!passwordInput.value.trim()) {
                    e.preventDefault();
                    feedback.textContent = 'Silakan masukkan konfirmasi kata sandi terlebih dahulu.';
                    feedback.classList.remove('hidden');
                    return;
                }

                feedback.classList.add('hidden');
                const action = form.getAttribute('action') || '';
                if (action.includes('/preview-')) {
                    e.preventDefault();
                    overlay?.classList.add('is-open');
                }
            });

            cancelBtn?.addEventListener('click', () => {
                overlay?.classList.remove('is-open');
            });

            overlay?.addEventListener('click', (e) => {
                if (e.target === overlay) {
                    overlay.classList.remove('is-open');
                }
            });

            yesBtn?.addEventListener('click', () => {
                const action = form?.getAttribute('action') || '';
                if (action.includes('/preview-')) {
                    window.location.href = action;
                    return;
                }
                overlay?.classList.remove('is-open');
                form?.submit();
            });
        });
    </script>
</body>
</html>