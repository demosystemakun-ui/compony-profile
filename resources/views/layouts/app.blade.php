<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">

    {{-- ═══ NATIVE APP-LIKE EXPERIENCE ═══ --}}
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="PICT">
    <meta name="theme-color" content="#ffffff">

    {{-- ═══ SEO ═══ --}}
    <title>@yield('title', 'PT Patimban International Car Terminal — PICT')</title>
    <meta name="description" content="@yield('meta_description', 'PT Patimban International Car Terminal (PICT) — Indonesia\'s premier automotive gateway and modern roll-on/roll-off (Ro-Ro) terminal at Patimban Port, West Java.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- ═══ ICONS ═══ --}}
    <link rel="icon" type="image/png" href="{{ asset('assets/images/pict.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/pict.png') }}">

    {{-- ═══ FONTS ═══ --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        {{-- ═══ TAILWIND ═══ --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- ═══ TAILWIND TEXT COLOR → GLOBAL TOKENS ═══ --}}
    <script>
        (function () {
            const txt = (v) => `rgb(var(${v}) / <alpha-value>)`;
            const scale = (lightVar, mainVar) => ({
                50:  txt(lightVar),
                100: txt(lightVar),
                200: txt(lightVar),
                300: txt(lightVar),
                400: txt(mainVar),
                500: txt(mainVar),
                600: txt(mainVar),
                700: txt(mainVar),
                800: txt(mainVar),
                900: txt(mainVar),
                950: txt(mainVar)
            });
            const neutral = {
                50:  txt('--font-inverse-rgb'),
                100: txt('--font-inverse-rgb'),
                200: txt('--font-inverse-rgb'),
                300: txt('--font-inverse-rgb'),
                400: txt('--font-inverse-muted-rgb'),
                500: txt('--font-muted-rgb'),
                600: txt('--font-body-rgb'),
                700: txt('--font-body-rgb'),
                800: txt('--font-body-rgb'),
                900: txt('--font-heading-rgb'),
                950: txt('--font-heading-rgb')
            };

            tailwind.config = {
                theme: {
                    extend: {
                        textColor: {
                            slate: neutral,
                            gray: neutral,
                            zinc: neutral,
                            neutral: neutral,
                            stone: neutral,

                            white: txt('--font-inverse-rgb'),
                            black: txt('--font-body-rgb'),

                            red:     scale('--font-accent-light-rgb',  '--font-accent-rgb'),
                            rose:    scale('--font-accent-light-rgb',  '--font-accent-rgb'),
                            pink:    scale('--font-accent-light-rgb',  '--font-accent-rgb'),

                            blue:    scale('--font-info-light-rgb',    '--font-info-rgb'),
                            sky:     scale('--font-info-light-rgb',    '--font-info-rgb'),
                            indigo:  scale('--font-info-light-rgb',    '--font-info-rgb'),
                            violet:  scale('--font-info-light-rgb',    '--font-info-rgb'),
                            purple:  scale('--font-info-light-rgb',    '--font-info-rgb'),

                            amber:   scale('--font-warning-light-rgb', '--font-warning-rgb'),
                            orange:  scale('--font-warning-light-rgb', '--font-warning-rgb'),
                            yellow:  scale('--font-warning-light-rgb', '--font-warning-rgb'),

                            emerald: scale('--font-success-light-rgb', '--font-success-rgb'),
                            green:   scale('--font-success-light-rgb', '--font-success-rgb'),
                            teal:    scale('--font-success-light-rgb', '--font-success-rgb'),
                            lime:    scale('--font-success-light-rgb', '--font-success-rgb')
                        }
                    }
                }
            };
        })();
    </script>

    {{-- ═══ STYLESHEETS ═══ --}}
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vanilla-cookieconsent@3.0.1/dist/cookieconsent.css">

    <style>
    /* ═══ GLOBAL FONT — base fallback ═══ */
        body,
        body *,
        h1, h2, h3, h4, h5, h6,
        p, span, a, button, input, textarea, select {
            font-family: var(--site-font, 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif) !important;
        }

        .tap-highlight-transparent { -webkit-tap-highlight-color: transparent; }

        /* ═══ GOLD/BROWN ACCENTS ═══ */
        .text-gold   { color: #b45309; }
        .bg-gold     { background-color: #d97706; }
        .border-gold { border-color: #d97706; }

        /* ═══ FOOTER COMPACT OVERRIDES ═══ */
        footer { margin-top: auto; }
        footer .py-12 { padding-top: 2.5rem !important; padding-bottom: 2rem !important; }
        footer .py-10 { padding-top: 2rem !important;   padding-bottom: 1.5rem !important; }
        footer .py-8  { padding-top: 1.5rem !important; padding-bottom: 1.25rem !important; }

        footer .gap-8,
        footer .gap-10,
        footer .gap-12 { gap: 1.5rem !important; }

        footer .space-y-6 > :not([hidden]) ~ :not([hidden]) { margin-top: .75rem !important; }
        footer .space-y-4 > :not([hidden]) ~ :not([hidden]) { margin-top: .5rem !important; }

        footer h2,
        footer h3,
        footer h4 { margin-bottom: .75rem !important; line-height: 1.3 !important; }

        footer .border-t { margin-top: 1.5rem !important; padding-top: 1rem !important; }

        @media (max-width: 640px) {
            footer .py-12,
            footer .py-10 {
                padding-top: 2rem !important;
                padding-bottom: 1.5rem !important;
            }
            footer .grid { row-gap: 1.25rem !important; }
        }

      /* ═══ NAVBAR ═══ */
#mobileMenu, #mobileMenu *,
header, header * {
    font-family: var(--site-font-nav, 'Inter', system-ui, sans-serif) !important;
}
        #mobileMenu {
            transition: opacity 0.25s ease, transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            transform-origin: top center;
        }
        #mobileMenu.is-closed {
            opacity: 0;
            transform: scaleY(0.95) translateY(-10px);
            pointer-events: none;
        }
        #navSlider {
            transition: all 280ms cubic-bezier(0.25, 1, 0.5, 1);
            will-change: left, top, width, height;
        }
        .nav-tab { transition: color 0.2s ease; }

        /* ═══ NAVBAR: SHRINK ON SCROLL ═══ */
        :root { --nav-h: 54px; }

        #navbarWrapper {
            height: var(--nav-h);
            width: 100%;
            transition: width 400ms cubic-bezier(0.4, 0, 0.2, 1),
                        padding 400ms ease,
                        gap 400ms ease,
                        background-color 400ms ease,
                        box-shadow 400ms ease;
        }

        #navbarWrapper.is-shrunk {
            width: var(--nav-h) !important;   /* sama dengan tinggi → lingkaran */
            padding-left: 0 !important;
            padding-right: 0 !important;
            gap: 0 !important;
            justify-content: center !important;
            cursor: pointer;
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 10px 34px rgba(15, 23, 42, 0.15);
        }

        #navContainer,
        #rightActions,
        #brandText {
            transition: opacity 200ms ease, max-width 300ms ease;
        }

        #navbarWrapper.is-shrunk #navContainer,
        #navbarWrapper.is-shrunk #rightActions,
        #navbarWrapper.is-shrunk #brandText {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            width: 0 !important;
            min-width: 0 !important;
            max-width: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            border-width: 0 !important;
            overflow: hidden;
        }

        #navbarWrapper.is-shrunk #brandLink {
            gap: 0 !important;
            justify-content: center;
        }
        #navbarWrapper.is-shrunk #brandLogo {
            height: 28px;
            width: 28px;
            object-fit: contain;
        }

        #navbarWrapper.is-shrunk ~ #mobileMenu {
            opacity: 0;
            pointer-events: none;
        }

        @media (prefers-reduced-motion: reduce) {
            #mobileMenu, #navSlider, .nav-tab,
            #navbarWrapper, #navContainer, #rightActions, #brandText, #brandLogo {
                transition: none !important;
            }
        }

        /* ═══ PAGE TRANSITIONS (Swup) ═══
           CATATAN: will-change dihapus supaya position: sticky di dalam <main> tetap jalan */
        .transition-slide {
            transition: transform 0.35s cubic-bezier(0.25, 1, 0.5, 1),
                        opacity 0.3s ease;
        }
        html.is-animating .transition-slide {
            opacity: 0;
            transform: translateX(-35px);
        }
        html.is-rendering .transition-slide {
            opacity: 0;
            transform: translateX(35px);
        }
        @media (prefers-reduced-motion: reduce) {
            .transition-slide,
            html.is-animating .transition-slide,
            html.is-rendering .transition-slide {
                transition: none;
                transform: none;
                opacity: 1;
            }
        }
    </style>

      @stack('styles')

    {{-- ═══════════════════════════════════════════════════════════════
         🎨 GLOBAL THEME CONTROL — UBAH FONT & WARNA SEMUA HALAMAN DI SINI
         Format warna: "R G B" (tanpa koma, tanpa #)
    ═══════════════════════════════════════════════════════════════ --}}
    <style id="global-theme-control">
    :root {
        /* ═══ 1. FONT GLOBAL ═══ */
        --site-font:          'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
        --site-font-heading:  'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
        --site-font-nav:      'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;

        /* Bobot font sesuai style guide */
        --fw-hero:    700;   /* Hero heading — Plus Jakarta Sans 700 */
        --fw-heading: 600;   /* Section heading — Plus Jakarta Sans 600 */
        --fw-nav:     500;   /* Navigation — Inter 500 */
        --fw-body:    400;   /* Body text — Inter 400 */
        --fw-button:  600;   /* Button — Inter 600 */
        --fw-data:    500;   /* Data / angka — Inter 500 */

        /* ═══ 2. WARNA TEKS GLOBAL ═══ */
        --font-body-rgb:            30 41 59;
        --font-heading-rgb:         15 23 42;
        --font-muted-rgb:           100 116 139;
        --font-link-rgb:            38 52 122;
        --font-inverse-rgb:         255 255 255;
        --font-inverse-muted-rgb:   148 163 184;

        /* ═══ 3. WARNA AKSEN TEKS ═══ */
        --font-accent-rgb:          236 32 41;
        --font-accent-light-rgb:    253 164 175;
        --font-info-rgb:            37 99 235;
        --font-info-light-rgb:      191 219 254;
        --font-warning-rgb:         217 119 6;
        --font-warning-light-rgb:   253 230 138;
        --font-success-rgb:         5 150 105;
        --font-success-light-rgb:   167 243 208;
        --font-gold-rgb:            180 83 9;
    }

    /* ── 1. Base: semua Inter ── */
    body, body *, h1, h2, h3, h4, h5, h6,
    p, span, a, button, input, textarea, select {
        font-family: var(--site-font) !important;
    }

    /* ── 2. Heading: Plus Jakarta Sans ── */
    h1, h2, h3, h4, h5, h6,
    .font-hero, .font-heading {
        font-family: var(--site-font-heading) !important;
    }

    /* ── 3. Navigasi: Inter ── */
    header, header *, nav, nav *,
    #mobileMenu, #mobileMenu * {
        font-family: var(--site-font-nav) !important;
    }

    /* ── 4. Button & form: Inter ── */
    button, input, textarea, select,
    .btn, .sc-btn, .sc-seg, .sc-cta, .showcase-btn {
        font-family: var(--site-font) !important;
    }

    /* ── Default weight (Tailwind weight class tetap bisa menimpa) ── */
    h1 { font-weight: var(--fw-hero); }
    h2, h3, h4, h5, h6 { font-weight: var(--fw-heading); }
    body { font-weight: var(--fw-body); }
    nav a, .nav-tab, header a { font-weight: var(--fw-nav); }
    button, .btn, .sc-btn, .sc-seg, .sc-cta, .showcase-btn { font-weight: var(--fw-button); }
    .sc-num, [data-count], .tabular-nums { font-weight: var(--fw-data); font-variant-numeric: tabular-nums; }

    /* ── Utility class untuk pemakaian manual ── */
    .font-hero    { font-family: var(--site-font-heading) !important; font-weight: 700; }
    .font-heading { font-family: var(--site-font-heading) !important; font-weight: 600; }
    .font-body    { font-family: var(--site-font) !important;         font-weight: 400; }
    .font-nav     { font-family: var(--site-font-nav) !important;     font-weight: 500; }
    .font-button  { font-family: var(--site-font) !important;         font-weight: 600; }
    .font-data    { font-family: var(--site-font) !important;         font-weight: 500; font-variant-numeric: tabular-nums; }

    /* ── Warna dasar (utility Tailwind tetap bisa menimpa) ── */
    body { color: rgb(var(--font-body-rgb)); }
    h1, h2, h3, h4, h5, h6 { color: rgb(var(--font-heading-rgb)); }
    a { color: rgb(var(--font-link-rgb)); }

    /* ── Arbitrary hex yang dipakai di project → ikut token global ── */
    .text-\[\#26347a\] { color: rgb(var(--font-link-rgb)) !important; }
    .text-\[\#ec2029\] { color: rgb(var(--font-accent-rgb)) !important; }
    .text-\[\#0f1f4b\] { color: rgb(var(--font-heading-rgb)) !important; }
    .text-\[\#1e295d\] { color: rgb(var(--font-link-rgb)) !important; }

    /* ── Custom utility di layout ── */
    .text-gold { color: rgb(var(--font-gold-rgb)); }

    /* ── Token halaman home disambungkan ke token global ── */
    :root {
        --color-navy:   rgb(var(--font-link-rgb));
        --color-signal: rgb(var(--font-accent-rgb));
        --color-ink:    rgb(var(--font-body-rgb));
        --color-muted:  rgb(var(--font-muted-rgb));
    }

    /* ── Token Showcase disambungkan ke token global ── */
    .sc {
        --sc-navy:  rgb(var(--font-heading-rgb));
        --sc-red:   rgb(var(--font-accent-rgb));
        --sc-muted: rgb(var(--font-muted-rgb));
    }
    .sc-lbl,
    .sc-unit,
    .sc-donut-lbl {
        color: rgb(var(--font-muted-rgb)) !important;
    }

    /* ═══ BRIDGE: halaman About → token global ═══ */
    .pict-about {
        --pict-red:      rgb(var(--font-accent-rgb));
        --pict-red-deep: rgb(var(--font-accent-rgb));
        --pict-navy:     rgb(var(--font-heading-rgb));
        --pict-mist:     rgb(var(--font-inverse-rgb));
        --pict-blush:    rgb(var(--font-accent-light-rgb));
        --color-signal:  rgb(var(--font-accent-rgb));
        --color-navy:    rgb(var(--font-link-rgb));
        color: rgb(var(--font-body-rgb));
    }
    .text-\[\#b91c1c\] { color: rgb(var(--font-accent-rgb)) !important; }
    .text-\[\#0c1c36\] { color: rgb(var(--font-heading-rgb)) !important; }

    .pict-about .squiggle {
        background: rgb(var(--font-accent-rgb));
        -webkit-mask: no-repeat center / contain url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 84 10'%3E%3Cpath d='M2 5 Q12 -1 21 5 T42 5 T63 5 T82 5' fill='none' stroke='%23000' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E");
                mask: no-repeat center / contain url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 84 10'%3E%3Cpath d='M2 5 Q12 -1 21 5 T42 5 T63 5 T82 5' fill='none' stroke='%23000' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E");
    }
</style>
</head>

<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen antialiased tap-highlight-transparent">

    {{-- ═══ SKIP TO CONTENT (a11y) ═══ --}}
    <a href="#swup"
       class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[100] focus:bg-white focus:text-red-700 focus:px-4 focus:py-2 focus:rounded-lg focus:shadow-lg">
        Skip to main content
    </a>

    {{-- ═══ NAVBAR ═══ --}}
    @include('layouts.navbar')

    {{-- ═══ MAIN CONTENT ═══
         overflow-x-clip (bukan overflow-hidden) supaya position: sticky tidak mati --}}
    <main id="swup" class="transition-slide flex-grow w-full overflow-x-clip pt-0" role="main">
        @yield('content')
    </main>

    {{-- ═══ BACK TO TOP ═══ --}}
    <button id="backToTop"
            type="button"
            aria-label="Back to top"
            class="fixed bottom-6 right-4 md:bottom-6 md:right-6 w-11 h-11 md:w-12 md:h-12 rounded-full bg-red-900 text-amber-400 border border-amber-500/30 shadow-xl hover:bg-red-800 transition duration-300 hidden z-50 items-center justify-center focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-900 active:scale-90"
            style="margin-bottom: env(safe-area-inset-bottom);">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
        </svg>
    </button>

    {{-- ═══ FOOTER ═══ --}}
    @include('layouts.footer')

    <!-- {{-- ═══════════════════════════════════════════════════════════════
         OFFICIAL NOTICE MODAL (Public pages only)
    ═══════════════════════════════════════════════════════════════ --}}
    @if(!request()->is('pict-internal-admin-portal*'))
    <div id="scamWarningModal" class="fixed inset-0 z-[9999] hidden bg-gray-900/75 backdrop-blur-sm" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 flex items-center justify-center p-4 overflow-y-auto">
            <div class="relative w-full max-w-2xl rounded-2xl bg-white shadow-2xl border border-gray-100 overflow-hidden transform transition-all">
                <div class="p-2 sm:p-3 bg-white flex items-center justify-center">
                    <img id="modal-title"
                         src="{{ asset('assets/images/PICT-Notice.png') }}"
                         alt="Official Notice — PT Patimban International Car Terminal"
                         class="w-full h-auto max-h-[75vh] object-contain rounded-xl">
                </div>

                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                    <button type="button" id="closeModalBtn" class="inline-flex w-full justify-center rounded-lg border border-transparent bg-[#26347a] px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-900 focus:ring-offset-2 sm:ml-3 sm:w-auto transition-colors">
                        I Understand
                    </button>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Modal Specific Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('scamWarningModal');
            const closeBtn = document.getElementById('closeModalBtn');

            if (!modal || !closeBtn) return;

            const lastSeen = localStorage.getItem('pict_scam_warning_last_seen');
            const now = new Date().getTime();
            const sevenDaysInMs = 7 * 24 * 60 * 60 * 1000;

            if (!lastSeen || (now - parseInt(lastSeen)) > sevenDaysInMs) {
                setTimeout(() => {
                    modal.classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                }, 1000);
            }

            closeBtn.addEventListener('click', function() {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
                localStorage.setItem('pict_scam_warning_last_seen', new Date().getTime().toString());
            });
        });
    </script>
    @endif

    {{-- ═══════════════════════════════════════════════════════════════
         GLOBAL SCRIPTS
    ═══════════════════════════════════════════════════════════════ --}}
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

    {{-- Swup + plugin (urutan penting: core dulu, baru plugin) --}}
    <script src="https://unpkg.com/swup@4"></script>
    <script src="https://unpkg.com/@swup/head-plugin@2"></script>
    <script src="https://unpkg.com/@swup/scripts-plugin@2"></script>

    <script>
    (function () {
        'use strict';

        /* ═══════════════════════════════════════════════════════════════
           AOS (global — dipakai semua halaman)
        ═══════════════════════════════════════════════════════════════ */
        function initAOS() {
            if (typeof AOS === 'undefined') return;
            AOS.init({
                duration: 900,
                easing: 'ease-out-cubic',
                once: true,
                offset: 120
            });
            AOS.refreshHard();
        }

        /* ═══════════════════════════════════════════════════════════════
           BACK TO TOP (listener dipasang sekali)
        ═══════════════════════════════════════════════════════════════ */
        const backToTop = document.getElementById('backToTop');

        function updateBackToTop() {
            if (!backToTop) return;
            const show = window.scrollY > 300;
            backToTop.classList.toggle('hidden', !show);
            backToTop.classList.toggle('flex', show);
        }

        window.addEventListener('scroll', updateBackToTop, { passive: true });
        backToTop?.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        updateBackToTop();

        /* ═══════════════════════════════════════════════════════════════
           SWUP PAGE TRANSITIONS
        ═══════════════════════════════════════════════════════════════ */
        if (typeof Swup !== 'undefined' && !window.swup) {
            const plugins = [];
            if (typeof SwupHeadPlugin    !== 'undefined') plugins.push(new SwupHeadPlugin());
            if (typeof SwupScriptsPlugin !== 'undefined') plugins.push(new SwupScriptsPlugin({ head: true, body: true }));

            window.swup = new Swup({
                /* #page-scripts = wadah script per-halaman, supaya script halaman dijalankan ulang */
                containers: ['#swup', '#page-scripts'],
                plugins: plugins,

                /* Halaman yang dibuka dengan load penuh (tanpa Swup) */
                ignoreVisit: (url, { el } = {}) => {
                    if (el?.closest('[data-no-swup]')) return true;
                    if (el?.target === '_blank') return true;
                    return /^\/(contact|pict-internal-admin-portal|tarif\/|media\/|api\/)/.test(url)
                        || /\.(pdf|zip|docx?|xlsx?)(\?|$)/i.test(url);
                }
            });

            window.swup.hooks.on('page:view', () => {
                window.scrollTo({ top: 0, behavior: 'instant' });
                updateBackToTop();
                initAOS();
            });
        }

        /* Load pertama */
        initAOS();
    })();
    </script>

    {{-- Script per-halaman (ikut diganti oleh Swup lewat #page-scripts) --}}
    <div id="page-scripts">
        @stack('scripts')
    </div>

    {{-- ═══ AI CHATBOT WIDGET ═══ --}}
    @include('layouts.ai-chat')

    {{-- ═══ COOKIE CONSENT ═══ --}}
    @include('layouts.cookie-banner')

    <script src="https://cdn.jsdelivr.net/npm/vanilla-cookieconsent@3.0.1/dist/cookieconsent.umd.js"></script>
    <script src="{{ asset('assets/js/cookie-consent.js') }}"></script>
</body>
</html>