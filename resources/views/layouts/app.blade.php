<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Web Kelas')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#EFF6FF',
                            100: '#DBEAFE',
                            200: '#BFDBFE',
                            300: '#93C5FD',
                            400: '#60A5FA',
                            500: '#3B82F6',
                            600: '#1D4ED8',
                            700: '#1E40AF',
                            800: '#1E3A8A',
                            900: '#0F172A',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Base accessibility & interaction affordances (R-32, R-39) */
        html {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
            scroll-behavior: smooth;
        }
        a[href], button:not(:disabled), summary, select:not(:disabled), label[for],
        label:has(> input[type="checkbox"], > input[type="radio"]),
        [role="button"], [role="link"], [role="tab"], [role="switch"],
        input[type="checkbox"], input[type="radio"], input[type="file"],
        input[type="submit"], input[type="button"], input[type="reset"] {
            cursor: pointer;
        }
        :disabled, [aria-disabled="true"] {
            cursor: not-allowed;
        }
        :focus-visible {
            outline: 2px solid #1D4ED8;
            outline-offset: 2px;
        }
        .skip-link {
            position: absolute;
            top: -48px;
            left: 16px;
            z-index: 100;
            background: #1D4ED8;
            color: #FFFFFF;
            padding: 10px 16px;
            border-radius: 0 0 12px 12px;
            font-size: 13px;
            font-weight: 700;
            transition: top 0.15s ease;
        }
        .skip-link:focus {
            top: 0;
        }
        .surface-card {
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
        @media print {
            .no-print { display: none !important; }
            body { background-color: #ffffff !important; color: #000000 !important; }
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#0F172A] min-h-screen flex flex-col antialiased">
    <a href="#main-content" class="skip-link no-print">Lewati ke konten utama</a>

    @auth
        <header class="no-print">
            @include('partials.navbar')
        </header>
    @endauth

    <main id="main-content" tabindex="-1" class="flex-1 container mx-auto py-6 px-4 focus:outline-none">
        @if(session('success'))
            <div role="status" class="mb-5 p-3.5 bg-[#DBEAFE] border border-[#BFDBFE] text-[#1E3A8A] rounded-2xl text-sm font-medium flex items-center justify-between gap-3 no-print">
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-[#1D4ED8] shrink-0" aria-hidden="true"></i>
                    <span>{{ session('success') }}</span>
                </span>
                <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi"
                        class="min-w-[36px] min-h-[36px] rounded-xl text-[#1E3A8A] hover:bg-[#BFDBFE]/60 font-bold flex items-center justify-center shrink-0 transition-colors">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div role="alert" class="mb-5 p-3.5 bg-[#FEF3C7] border border-[#FDE68A] text-[#92400E] rounded-2xl text-sm font-medium flex items-center justify-between gap-3 no-print">
                <span class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-[#B45309] shrink-0" aria-hidden="true"></i>
                    <span>{{ session('error') }}</span>
                </span>
                <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup peringatan"
                        class="min-w-[36px] min-h-[36px] rounded-xl text-[#92400E] hover:bg-[#FDE68A]/70 font-bold flex items-center justify-center shrink-0 transition-colors">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="mb-5 p-4 bg-[#FEF3C7] border border-[#FDE68A] text-[#92400E] rounded-2xl text-xs sm:text-sm no-print">
                <p class="font-bold mb-1 flex items-center gap-1.5">
                    <i class="fa-solid fa-triangle-exclamation text-[#B45309]" aria-hidden="true"></i>
                    <span>Periksa kembali isian berikut:</span>
                </p>
                <ul class="list-disc list-inside space-y-0.5 ml-2">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    @auth
    <footer class="no-print border-t border-slate-200 bg-white mt-10">
        <div class="container mx-auto px-4 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#475569]">
            <span>Web Kelas &bull; Sistem Informasi 2A &bull; Politeknik Negeri Subang</span>
            <span>Kelompok 4: Profil Kelas, Mahasiswa, Struktur, dan Laporan</span>
        </div>
    </footer>
    @endauth

    <script>
        (function () {
            let activeModal = null;
            let lastTrigger = null;

            function getFocusable(container) {
                return Array.from(container.querySelectorAll(
                    'a[href], button:not([disabled]), textarea:not([disabled]), input:not([type="hidden"]):not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])'
                )).filter((el) => el.offsetParent !== null);
            }

            window.openModal = function (id) {
                const el = document.getElementById(id);
                if (!el) return;
                lastTrigger = document.activeElement instanceof HTMLElement ? document.activeElement : null;
                activeModal = el;
                el.classList.remove('hidden');
                el.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
                const focusables = getFocusable(el);
                if (focusables.length > 0) {
                    focusables[0].focus();
                }
            };

            window.closeModal = function (id) {
                const el = id ? document.getElementById(id) : activeModal;
                if (!el) return;
                el.classList.add('hidden');
                el.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
                if (activeModal === el) {
                    activeModal = null;
                }
                if (lastTrigger && typeof lastTrigger.focus === 'function') {
                    lastTrigger.focus();
                    lastTrigger = null;
                }
            };

            document.addEventListener('keydown', function (e) {
                if (!activeModal || activeModal.classList.contains('hidden')) return;
                if (e.key === 'Escape') {
                    e.preventDefault();
                    window.closeModal(activeModal.id);
                    return;
                }
                if (e.key === 'Tab') {
                    const focusables = getFocusable(activeModal);
                    if (focusables.length === 0) return;
                    const first = focusables[0];
                    const last = focusables[focusables.length - 1];
                    if (e.shiftKey && document.activeElement === first) {
                        e.preventDefault();
                        last.focus();
                    } else if (!e.shiftKey && document.activeElement === last) {
                        e.preventDefault();
                        first.focus();
                    }
                }
            });

            document.addEventListener('click', function (e) {
                if (activeModal && e.target === activeModal) {
                    window.closeModal(activeModal.id);
                }
            });

            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;
                if (form.dataset.submitting === 'true') {
                    e.preventDefault();
                    return;
                }
                const submitBtn = form.querySelector('button[type="submit"]:not([data-no-loading])');
                if (submitBtn && !form.hasAttribute('onsubmit')) {
                    form.dataset.submitting = 'true';
                    submitBtn.disabled = true;
                    submitBtn.setAttribute('aria-busy', 'true');
                    if (!submitBtn.dataset.origText) {
                        submitBtn.dataset.origText = submitBtn.innerHTML;
                    }
                    submitBtn.textContent = 'Memproses...';
                }
            });
        })();
    </script>
</body>
</html>
