@php
    $backUrl = $backUrl ?? url('/preview-pustakawan-ubah-email');
    $verifyAction = $verifyAction ?? url('/preview-pustakawan-pengaturan?feedback=email');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>batabutu — Verifikasi Ubah Email Pustakawan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .otp-email-stack {
            width: 100%;
            max-width: 28rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .otp-circles-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 1.25rem;
            margin-bottom: 1.25rem;
        }

        .otp-digit-circle {
            width: 3.15rem;
            height: 3.15rem;
            border-radius: 9999px;
            border: 1px solid #C8A064;
            background-color: #FFFFFF;
            color: #2C3E50;
            font-size: 1rem;
            font-weight: 700;
            text-align: center;
            box-sizing: border-box;
        }

        .otp-digit-circle::placeholder {
            color: #E2D5C1;
            font-weight: 500;
        }

        .otp-digit-circle:focus {
            outline: none;
            border-color: #465362;
            box-shadow: 0 0 0 2px rgba(216, 181, 132, 0.35);
        }

        .pill-submit-btn {
            width: 100%;
            padding: 0.625rem 1.5rem;
            border-radius: 9999px;
            border: none;
            background-color: #465362;
            color: #FFFFFF;
            font-size: 0.875rem;
            font-weight: 500;
            line-height: 1.25rem;
            cursor: pointer;
            box-sizing: border-box;
        }

        .pill-submit-btn:hover {
            background-color: #384350;
        }

        .resend-otp-btn {
            margin-top: 1rem;
            border: none;
            background: transparent;
            color: #2C3E50;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 3px;
            cursor: pointer;
        }

        .resend-otp-btn:hover {
            color: #465362;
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

    {{-- Header Kembali & Judul Ubah Email --}}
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
                    src="{{ asset('images/doodle-ubah-email.png') }}"
                    alt="Maskot Ubah Email"
                    class="w-11 h-11 object-contain shrink-0"
                    onerror="this.style.display='none'"
                >
                <h1 class="text-xl sm:text-2xl font-bold text-[#2C3E50]">
                    Ubah Email
                </h1>
            </div>
        </div>
    </header>

    {{-- Konten Tengah OTP 4 Digit --}}
    <main class="flex-1 w-full flex flex-col items-center justify-center px-4 pt-1 sm:pt-6 pb-10">
        <div class="otp-email-stack">
            <p class="text-xs sm:text-sm font-bold text-[#2C3E50]">
                Kode OTP sudah dikirim ke email baru-mu.
            </p>

            <form id="email-otp-form" method="POST" action="{{ $verifyAction }}" class="w-full flex flex-col items-center">
                @csrf
                <input type="hidden" id="email-otp-combined" name="otp" value="">

                <div class="otp-circles-row">
                    <input type="text" inputmode="numeric" maxlength="1" placeholder="0" aria-label="Digit OTP 1" class="otp-digit-circle">
                    <input type="text" inputmode="numeric" maxlength="1" placeholder="0" aria-label="Digit OTP 2" class="otp-digit-circle">
                    <input type="text" inputmode="numeric" maxlength="1" placeholder="0" aria-label="Digit OTP 3" class="otp-digit-circle">
                    <input type="text" inputmode="numeric" maxlength="1" placeholder="0" aria-label="Digit OTP 4" class="otp-digit-circle">
                </div>

                <button type="submit" class="pill-submit-btn transition">
                    Lanjut
                </button>
            </form>

            <button id="resend-email-otp-btn" type="button" class="resend-otp-btn">
                Kirim ulang kode
            </button>

            <p id="email-otp-feedback" class="hidden mt-3 text-xs font-medium text-[#C96A5B]"></p>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const digits = Array.from(document.querySelectorAll('.otp-digit-circle'));
            const combinedInput = document.getElementById('email-otp-combined');
            const form = document.getElementById('email-otp-form');
            const resendBtn = document.getElementById('resend-email-otp-btn');
            const feedback = document.getElementById('email-otp-feedback');

            digits.forEach((input, idx) => {
                input.addEventListener('input', (e) => {
                    const clean = e.target.value.replace(/\D/g, '').slice(0, 1);
                    e.target.value = clean;
                    if (clean && idx < digits.length - 1) {
                        digits[idx + 1].focus();
                    }
                });

                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && !input.value && idx > 0) {
                        digits[idx - 1].focus();
                    }
                });

                input.addEventListener('paste', (e) => {
                    const pasted = (e.clipboardData?.getData('text') || '').replace(/\D/g, '').slice(0, digits.length);
                    if (!pasted) return;
                    e.preventDefault();
                    pasted.split('').forEach((char, i) => {
                        if (digits[i]) digits[i].value = char;
                    });
                    const nextFocus = Math.min(pasted.length, digits.length - 1);
                    digits[nextFocus]?.focus();
                });
            });

            form?.addEventListener('submit', (e) => {
                const code = digits.map((d) => d.value.trim()).join('');
                combinedInput.value = code;
                const action = form.getAttribute('action') || '';

                if (code.length < 4) {
                    e.preventDefault();
                    feedback.style.color = '#C96A5B';
                    feedback.textContent = 'Mohon lengkapi 4 digit kode OTP.';
                    feedback.classList.remove('hidden');
                    return;
                }

                if (action.includes('/preview-')) {
                    e.preventDefault();
                    window.location.href = action;
                }
            });

            resendBtn?.addEventListener('click', () => {
                feedback.style.color = '#2C3E50';
                feedback.textContent = 'Kode OTP baru telah dikirim ke email baru Anda.';
                feedback.classList.remove('hidden');
            });
        });
    </script>
</body>
</html>