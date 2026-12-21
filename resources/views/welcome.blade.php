@extends('layouts.app')

@section('title', 'PT Patimban International Car Terminal — PICT')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    /* ═══ DESIGN SYSTEM — PICT HOME ═══ */
    :root {
        --color-navy:   #26347a;
        --color-signal: #ec2029;
        --color-ink:    #0f172a;
        --color-muted:  #64748b;
        --color-line:   #cbd5e1;
    }

    body, .pict-hero, .pict-hero *, h1, h2, h3, h4, h5, p, span, div, a {
        font-family: 'Century Gothic', 'CenturyGothic', 'Poppins', sans-serif !important;
    }

    /* ═══ HERO BASE (Split Layout Putih / Foto) ═══ */
    .pict-hero {
        position: relative;
        overflow: hidden;
        background-color: #ffffff;
        min-height: 100vh;
        display: flex;
        align-items: center;
        border-bottom: 1px solid #e2e8f0;
    }

    .hero-split-wrapper {
        position: absolute;
        top: 0; right: 0; bottom: 0; left: 0;
        width: 100%; height: 100%;
        z-index: 0;
    }

    @media (min-width: 1024px) {
        .hero-split-wrapper {
            width: 65%;
            left: auto;
            clip-path: polygon(25% 0, 100% 0, 100% 100%, 0% 100%);
        }
    }

    .hero-bg-img {
        position: absolute; inset: 0; width: 100%; height: 100%;
        object-fit: cover; z-index: 0;
        object-position: center;
        transform-origin: 60% 50%;
        animation: kenBurns 24s ease-in-out infinite alternate;
    }

    /* Tampilan Hero di Mobile */
    @media (max-width: 1023px) {
        .pict-hero {
            min-height: auto;
            padding-top: 7rem;
            padding-bottom: 7rem;
            background-color: #0f172a;
        }
        .hero-split-wrapper {
            opacity: 1;
            width: 100%;
        }
        .pict-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, rgba(15, 23, 42, 0.95), rgba(15, 23, 42, 0.6));
            z-index: 1;
        }
        .hero-content-wrap {
            z-index: 10;
        }
        .pict-hero h1 {
            color: #ffffff !important;
        }
        .pict-hero h1 span {
            color: #ec2029 !important;
        }
        .pict-hero p {
            color: #cbd5e1 !important;
        }
        .showcase-btn {
            color: #ffffff !important;
            border-color: rgba(255,255,255,.6) !important;
        }
    }   

    .hero-content-wrap {
        position: relative;
        z-index: 10;
        width: 100%;
    }

    /* ═══ ANIMASI HERO ═══ */
    @keyframes kenBurns {
        from { transform: scale(1.02) translate3d(0, 0, 0); }
        to   { transform: scale(1.14) translate3d(-1.5%, -1%, 0); }
    }
    @keyframes heroRise {
        from { opacity: 0; transform: translateY(34px); }
        to   { opacity: 1; transform: none; }
    }
    @keyframes floatY {
        0%, 100% { transform: translateY(0); }
        50%      { transform: translateY(-14px); }
    }
    @keyframes shimmer {
        to { background-position: -200% 0; }
    }
    @keyframes ringPulse {
        0%   { box-shadow: 0 0 0 0 rgba(236, 32, 41, .45); }
        100% { box-shadow: 0 0 0 16px rgba(236, 32, 41, 0); }
    }

    .hero-rise {
        animation: heroRise .9s cubic-bezier(.22, 1, .36, 1) both;
        animation-delay: var(--d, 0ms);
    }

    .text-shimmer {
        background: linear-gradient(90deg, #ec2029 0%, #ff7a80 35%, #ec2029 70%);
        background-size: 200% 100%;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: shimmer 4s linear infinite;
    }

    .hero-chip {
        position: absolute;
        display: flex;
        flex-direction: column;
        gap: .15rem;
        padding: .9rem 1.2rem;
        border-radius: 1rem;
        background: rgba(255, 255, 255, .9);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-left: 4px solid #ec2029;
        box-shadow: 0 18px 40px -16px rgba(15, 23, 42, .45);
        animation: floatY 6s ease-in-out infinite;
        animation-delay: var(--fd, 0s);
        z-index: 5;
    }
    .hero-chip-num { font-size: 1.6rem; font-weight: 800; color: #26347a; line-height: 1; }
    .hero-chip-lbl { font-size: .72rem; font-weight: 600; color: #64748b; letter-spacing: .04em; }

    .showcase-btn {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .65rem 1rem;
        font-size: .8rem;
        font-weight: 700;
        color: #26347a;
        border: 2px solid #26347a;
        background: transparent;
        transition: background-color .25s ease, color .25s ease, transform .25s ease;
        cursor: pointer;
        margin-right: 1rem;
    }
    .showcase-btn:hover { background: #26347a; color: #fff !important; transform: translateY(-2px); }
    .showcase-btn .play-dot {
        display: grid; place-items: center;
        width: 1.4rem; height: 1.4rem; border-radius: 9999px;
        background: #ec2029; color: #fff;
        animation: ringPulse 1.6s ease-out infinite;
    }

    /* ═══ MARQUEE ═══ */
    .marquee-strip {
        position: relative;
        margin-top: 3.5rem;
        background: #0c1c36;
        color: #fff;
        overflow: hidden;
        border-block: 1px solid rgba(255,255,255,.08);
    }
    .marquee-track {
        display: flex;
        width: max-content;
        animation: marquee 40s linear infinite;
    }
    .marquee-strip:hover .marquee-track { animation-play-state: paused; }
    .marquee-group { display: flex; }
    .marquee-item {
        display: flex; align-items: center; gap: 1.25rem;
        padding: 1rem 1.25rem 1rem 0;
        font-size: .8rem; font-weight: 700;
        letter-spacing: .14em; text-transform: uppercase;
        white-space: nowrap;
    }
    .marquee-item::after {
        content: ''; width: .5rem; height: .5rem;
        background: #ec2029; transform: rotate(45deg);
    }
    @keyframes marquee { to { transform: translateX(-50%); } }

    /* ═══ STATS STRIP ═══ */
    .stats-strip-container { margin-top: -60px; position: relative; z-index: 30; }
    .stat-cell { transition: transform .35s cubic-bezier(.22, 1, .36, 1); }
    .stat-cell:hover { transform: translateY(-6px); }
    .stat-cell svg { transition: transform .4s cubic-bezier(.34, 1.56, .64, 1), color .3s ease; }
    .stat-cell:hover svg { transform: scale(1.35) rotate(-8deg); color: #ec2029; }

    /* ═══ EYEBROW ═══ */
    .eyebrow {
        display: inline-block; font-size: 0.75rem; font-weight: 800;
        letter-spacing: 0.22em; text-transform: uppercase; color: var(--color-signal);
    }

    /* ═══ ROUTE FILTER BUTTONS ═══ */
    .route-filter-btn { color: var(--color-muted); }
    .route-filter-btn.is-active {
        background: #ffffff; color: var(--color-ink);
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
    }

    /* Garis rute yang "mengalir" */
    .route-flow { stroke-dasharray: 6 6; animation: routeFlow 1s linear infinite; }
    @keyframes routeFlow { to { stroke-dashoffset: -12; } }

    /* ═══ LEAFLET CUSTOM POPUP ═══ */
    .leaflet-popup-content-wrapper {
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);
    }
    .leaflet-popup-content { margin: 12px 16px; }

    .custom-tooltip {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
        padding: 4px 8px;
    }
    .custom-tooltip::before { display: none; }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.4; }
        50%      { transform: scale(1.5); opacity: 0; }
    }

    /* ═══ ACTION STRIP ═══ */
    .float-slow { animation: floatY 9s ease-in-out infinite; }
    .btn-pulse { position: relative; }
    .btn-pulse::after {
        content: ''; position: absolute; inset: 0; border-radius: 9999px;
        animation: ringPulse 2s ease-out infinite;
        pointer-events: none;
    }

    /* ═══ CASE STUDY / EDITORIAL GALLERY (HYBRID MODE) ═══ */
    .hero-case-wrapper {
        position: relative;
        display: flex !important;
        flex-direction: column !important;
        gap: 1.5rem;
        width: 100%;
        padding: 2.5rem 0;
        overflow: hidden;
        mask-image: linear-gradient(to right, transparent, black 5%, black 95%, transparent);
        -webkit-mask-image: linear-gradient(to right, transparent, black 5%, black 95%, transparent);
    }

    .hero-case-row {
        display: flex !important;
        flex-direction: row !important;
        gap: 1.5rem;
        width: max-content;
        will-change: transform;
        transition: transform 0.1s linear;
    }

    @media (min-width: 1024px) {
        .hero-case-row.is-auto-animate.is-one {
            animation: slide-left 40s linear infinite;
        }
        .hero-case-row.is-auto-animate.is-two {
            animation: slide-right 40s linear infinite;
        }
    }

    @keyframes slide-left {
        0% { transform: translateX(0); }
        100% { transform: translateX(-33.333%); }
    }
    @keyframes slide-right {
        0% { transform: translateX(-33.333%); }
        100% { transform: translateX(0); }
    }

    /* Galeri Mobile (Swipe + Peeking) */
    @media (max-width: 1023px) {
        .hero-case-wrapper {
            mask-image: none !important;
            -webkit-mask-image: none !important;
            padding: 1rem 0;
        }
        .hero-case-row {
            width: 100%;
            overflow-x: auto !important;
            scroll-snap-type: x mandatory;
            padding-bottom: 1.5rem;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            transition: none;
        }
        .hero-case-row::-webkit-scrollbar {
            display: none;
        }
        .hero-case-row.is-one,
        .hero-case-row.is-two {
            animation: none !important;
        }
        .hero-case-item {
            width: 85vw !important;
            max-width: 320px;
            scroll-snap-align: start;
        }
    }

    .hero-case-item {
        position: relative;
        flex: 0 0 auto !important;
        height: 360px;
        border-radius: 1.25rem;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        background-color: #e2e8f0;
    }

    @media (min-width: 1024px) {
        .hero-case-item {
            width: 320px;
            height: 400px;
        }
    }

    .hero-case-item img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        z-index: 0;
    }

    .hero-case-item:hover img {
        transform: scale(1.05);
    }

    .hero-case-gradient {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0) 60%);
        pointer-events: none;
        z-index: 1;
    }

    .hero-case-content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 1.5rem;
        display: flex !important;
        flex-direction: column !important;
        gap: 0.25rem;
        color: white;
        z-index: 2;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    .hero-case-content h3 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin: 0;
    }

    .hero-case-content p {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin: 0;
    }

    .hero-case-tag {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-top: 0.5rem;
        align-self: flex-start;
    }

    .gallery-empty-state {
        border: 1px dashed var(--color-line, #cbd5e1);
        border-radius: 1rem;
        background: #ffffff;
        padding: 3rem 1.5rem;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.75rem;
    }

  

/* ═══════════════════════════════════════════════════════════════
   SHOWCASE MODE — LIVING DECOR EDITION (FINAL)
═══════════════════════════════════════════════════════════════ */
.sc {
    position: fixed; inset: 0;
    z-index: 2147483000;
    background: #fafbfc;
    color: #0f172a;
    overflow: hidden;
    opacity: 0; visibility: hidden; pointer-events: none;
    transition: opacity .6s cubic-bezier(.16,1,.3,1), visibility 0s linear .6s;
    outline: none;
    --sc-pt: clamp(72px, 11vh, 104px);
    --sc-pb: clamp(88px, 14vh, 120px);
    --sc-px: clamp(20px, 5vw, 80px);
    --sc-navy: #0f1f4b;
    --sc-red: #e11d48;
    --sc-muted: #64748b;
    --sc-ease: cubic-bezier(.16,1,.3,1);
    --sc-bounce: cubic-bezier(.34,1.56,.64,1);
}
.sc.is-open {
    opacity: 1; visibility: visible; pointer-events: auto;
    transition: opacity .6s cubic-bezier(.16,1,.3,1), visibility 0s;
}
.sc.is-idle { cursor: none; }
.sc.is-idle .sc-controls,
.sc.is-idle .sc-bottom { opacity: 0; pointer-events: none; }

.sc-ship, .sc-grid-lines, .sc-dot, .sc-wave { display: none !important; }

/* ═══════════════════════════════════════════════════════════════
   1. AMBIENT BACKGROUND + DECOR LAYER
═══════════════════════════════════════════════════════════════ */
.sc-bg {
    position: absolute; inset: 0;
    background:
        radial-gradient(at 15% 10%, rgba(255,228,230,.65) 0%, transparent 48%),
        radial-gradient(at 85% 90%, rgba(219,234,254,.6) 0%, transparent 48%),
        radial-gradient(at 50% 50%, rgba(254,243,199,.35) 0%, transparent 55%),
        #fafbfc;
    background-size: 200% 200%;
    animation: scMeshDrift 22s ease-in-out infinite alternate;
}
@keyframes scMeshDrift {
    0%   { background-position: 0% 0%, 100% 100%, 50% 50%; }
    100% { background-position: 40% 30%, 60% 70%, 30% 60%; }
}

.sc-blob {
    position: absolute; border-radius: 9999px; filter: blur(120px);
    animation: scDrift 26s ease-in-out infinite alternate;
    will-change: transform;
}
.sc-b1 { width: 50vmax; height: 50vmax; background: #ffe4e6; opacity: .5; left: -18vmax; top: -18vmax; }
.sc-b2 { width: 50vmax; height: 50vmax; background: #dbeafe; opacity: .45; right: -18vmax; bottom: -18vmax; animation-delay: -9s; }
.sc-b3 { display: none; }
@keyframes scDrift { to { transform: translate3d(5vmax, 4vmax, 0) scale(1.1); } }

/* Floating orbs */
.sc-orbs {
    position: absolute; inset: 0;
    pointer-events: none; overflow: hidden;
    z-index: 1;
}
.sc-orb {
    position: absolute; border-radius: 9999px;
    filter: blur(42px); opacity: .4;
    will-change: transform, opacity;
    animation: scOrbFloat 18s ease-in-out infinite;
}
.sc-orb:nth-child(1) { width: 200px; height: 200px; background: #fecdd3; top: 12%; left: 8%;  animation-delay: 0s; }
.sc-orb:nth-child(2) { width: 160px; height: 160px; background: #bfdbfe; top: 58%; right: 12%; animation-delay: -4.5s; }
.sc-orb:nth-child(3) { width: 240px; height: 240px; background: #fef3c7; bottom: 12%; left: 38%; animation-delay: -9s; }
.sc-orb:nth-child(4) { width: 140px; height: 140px; background: #ddd6fe; top: 28%; right: 28%; animation-delay: -13.5s; }
@keyframes scOrbFloat {
    0%, 100% { transform: translate(0, 0) scale(1); opacity: .4; }
    33%      { transform: translate(35px, -45px) scale(1.12); opacity: .55; }
    66%      { transform: translate(-28px, 32px) scale(.94); opacity: .32; }
}

/* ── DECOR LAYER (hiasan geometris) ── */
.sc-decor {
    position: absolute; inset: 0;
    pointer-events: none; overflow: hidden;
    z-index: 2;
}
.sc-decor-grid {
    position: absolute; inset: 0;
    background-image: radial-gradient(circle, rgba(15,31,75,.09) 1px, transparent 1px);
    background-size: 28px 28px;
    mask-image: radial-gradient(ellipse at center, black 30%, transparent 78%);
    -webkit-mask-image: radial-gradient(ellipse at center, black 30%, transparent 78%);
    animation: scGridDrift 30s linear infinite;
}
@keyframes scGridDrift {
    to { background-position: 28px 28px; }
}

.sc-decor-ring {
    position: absolute;
    opacity: .55;
    will-change: transform;
}
.sc-ring-1 {
    width: clamp(280px, 40vw, 560px); height: auto;
    top: -8%; right: -6%;
    animation: scRingRotate 40s linear infinite;
}
.sc-ring-2 {
    width: clamp(220px, 30vw, 420px); height: auto;
    bottom: -10%; left: -6%;
    animation: scRingRotate 55s linear infinite reverse;
}
@keyframes scRingRotate {
    to { transform: rotate(360deg); }
}

.sc-decor-shape {
    position: absolute;
    background: linear-gradient(135deg, rgba(225,29,72,.14), rgba(59,130,246,.14));
    border-radius: 4px;
    animation: scShapeFloat 16s ease-in-out infinite;
    will-change: transform;
}
.sc-tri-1 {
    width: 44px; height: 44px;
    top: 18%; left: 6%;
    clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
    background: linear-gradient(135deg, rgba(225,29,72,.18), rgba(236,32,41,.05));
    animation-delay: 0s;
}
.sc-tri-2 {
    width: 60px; height: 60px;
    bottom: 14%; right: 10%;
    clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
    background: linear-gradient(135deg, rgba(59,130,246,.18), rgba(37,99,235,.05));
    animation-delay: -6s;
}
.sc-diamond-1 {
    width: 28px; height: 28px;
    top: 68%; left: 14%;
    transform: rotate(45deg);
    background: linear-gradient(135deg, rgba(225,29,72,.16), rgba(225,29,72,.02));
    animation-delay: -3s;
}
.sc-diamond-2 {
    width: 22px; height: 22px;
    top: 12%; right: 24%;
    transform: rotate(45deg);
    background: linear-gradient(135deg, rgba(15,31,75,.16), rgba(15,31,75,.02));
    animation-delay: -9s;
}
@keyframes scShapeFloat {
    0%, 100% { transform: translate(0,0) rotate(0deg); }
    50%      { transform: translate(14px,-20px) rotate(12deg); }
}
.sc-diamond-1, .sc-diamond-2 { animation-name: scDiamondFloat; }
@keyframes scDiamondFloat {
    0%, 100% { transform: translate(0,0) rotate(45deg); }
    50%      { transform: translate(-12px,16px) rotate(135deg); }
}

/* ═══════════════════════════════════════════════════════════════
   2. TOP BAR & CONTROLS
═══════════════════════════════════════════════════════════════ */
.sc-top {
    position: absolute; top: 0; left: 0; right: 0; z-index: 30;
    width: 100%; max-width: 100%; box-sizing: border-box;
    display: flex; align-items: center; justify-content: space-between; gap: 1rem;
    padding: clamp(16px, 2.4vh, 22px) var(--sc-px);
    background: transparent; border: none; box-shadow: none;
}
.sc-brand { display: flex; align-items: center; gap: .7rem; min-width: 0; }
.sc-logo {
    flex: none; width: clamp(36px, 4.2vh, 46px); height: auto;
    object-fit: contain; display: block;
    filter: drop-shadow(0 2px 6px rgba(15,31,75,.08));
    animation: scLogoPulse 4s ease-in-out infinite;
}
@keyframes scLogoPulse {
    0%, 100% { transform: scale(1); }
    50%      { transform: scale(1.06); }
}
.sc-brand-name {
    font-size: clamp(.65rem, .95vw, .8rem); font-weight: 700;
    letter-spacing: .03em; color: var(--sc-navy);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.sc-controls {
    flex: none; display: flex; gap: .45rem;
    transition: opacity .4s var(--sc-ease);
}
.sc-btn {
    position: relative;
    width: 40px; height: 40px; border-radius: 9999px;
    display: grid; place-items: center;
    background: rgba(255,255,255,.85);
    backdrop-filter: blur(14px) saturate(180%);
    -webkit-backdrop-filter: blur(14px) saturate(180%);
    border: 1px solid rgba(15,31,75,.08);
    color: var(--sc-navy); cursor: pointer;
    transition: all .3s var(--sc-ease);
    box-shadow: 0 2px 8px -2px rgba(15,31,75,.08);
}
.sc-btn:hover {
    background: var(--sc-navy); color: #fff;
    border-color: var(--sc-navy);
    transform: translateY(-2px) scale(1.06);
    box-shadow: 0 10px 24px -6px rgba(15,31,75,.32);
}
.sc-btn:active { transform: translateY(0) scale(.94); }
.sc-btn:focus-visible { outline: 2px solid var(--sc-red); outline-offset: 2px; }
.sc-btn svg { width: 16px; height: 16px; }
.sc .ico-play { display: none; }
.sc.is-paused .ico-play { display: block; }
.sc.is-paused .ico-pause { display: none; }

/* ═══════════════════════════════════════════════════════════════
   3. BOTTOM NAV — PILL NAVIGATION
═══════════════════════════════════════════════════════════════ */
.sc-bottom {
    position: absolute; left: 0; right: 0; bottom: 0; z-index: 30;
    display: flex; gap: .5rem;
    padding: 0 var(--sc-px) clamp(18px, 2.8vh, 26px);
    justify-content: center;
    overflow-x: auto;
    scrollbar-width: none; -ms-overflow-style: none;
    scroll-snap-type: x proximity;
    -webkit-overflow-scrolling: touch;
    transition: opacity .4s var(--sc-ease);
}
.sc-bottom::-webkit-scrollbar { display: none; }
.sc-seg {
    position: relative;
    flex: 0 0 auto; min-width: 0;
    display: inline-flex; align-items: center; justify-content: center;
    gap: .4rem;
    padding: .55rem 1rem;
    border-radius: 9999px;
    background: rgba(255,255,255,.75);
    backdrop-filter: blur(12px) saturate(160%);
    -webkit-backdrop-filter: blur(12px) saturate(160%);
    border: 1px solid rgba(15,31,75,.08);
    color: #64748b;
    cursor: pointer;
    font-size: clamp(.66rem, .82vw, .74rem);
    font-weight: 600; letter-spacing: .02em;
    white-space: nowrap; text-align: center;
    font-family: inherit;
    transition: all .35s var(--sc-ease);
    box-shadow: 0 2px 8px -4px rgba(15,31,75,.06);
    scroll-snap-align: center;
}
.sc-seg::before { display: none; }
.sc-seg:hover {
    background: #fff;
    border-color: rgba(15,31,75,.16);
    color: var(--sc-navy);
    transform: translateY(-2px);
    box-shadow: 0 8px 18px -6px rgba(15,31,75,.14);
}
.sc-seg:focus-visible { outline: 2px solid var(--sc-red); outline-offset: 2px; }
.sc-seg.is-current {
    background: var(--sc-navy); color: #fff;
    border-color: var(--sc-navy);
    box-shadow: 0 8px 24px -8px rgba(15,31,75,.45);
    transform: translateY(-1px);
}
.sc-seg.is-current::after {
    content: '';
    position: absolute; inset: -4px;
    border-radius: 9999px;
    border: 1.5px solid rgba(225,29,72,.35);
    animation: scPillRing 2.4s ease-in-out infinite;
    pointer-events: none;
}
@keyframes scPillRing {
    0%, 100% { opacity: 0; transform: scale(.94); }
    50%      { opacity: 1; transform: scale(1); }
}
.sc-seg.is-current:hover {
    transform: translateY(-1px) scale(1.02);
    background: var(--sc-navy); color: #fff;
}
.sc-seg-fill {
    position: absolute;
    left: 10px; right: 10px; bottom: 3px;
    height: 2px; border-radius: 999px;
    background: #fff;
    opacity: 0;
    transform-origin: left;
    transform: scaleX(0);
    pointer-events: none;
}
.sc-seg.is-current .sc-seg-fill { opacity: .85; }

@media (max-width: 640px) {
    .sc-bottom { justify-content: flex-start; padding-left: 16px; padding-right: 16px; }
    .sc-seg { padding: .5rem .85rem; font-size: .68rem; }
    .sc-brand-name { display: none; }
}

/* ═══════════════════════════════════════════════════════════════
   4. HINT
═══════════════════════════════════════════════════════════════ */
.sc-hint {
    position: absolute; left: 50%; bottom: clamp(84px, 13vh, 112px);
    transform: translateX(-50%) translateY(10px);
    z-index: 40;
    padding: .55rem 1rem; border-radius: 9999px;
    background: rgba(15,31,75,.95);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    color: #fff;
    font-size: .72rem; font-weight: 600; letter-spacing: .02em;
    opacity: 0; pointer-events: none;
    transition: opacity .45s var(--sc-ease), transform .45s var(--sc-ease);
    display: flex; align-items: center; gap: .55rem;
    box-shadow: 0 16px 40px -12px rgba(15,31,75,.45);
    white-space: nowrap;
}
.sc-hint.is-show { opacity: 1; transform: translateX(-50%) translateY(0); }
.sc-hint kbd {
    display: inline-block;
    padding: 2px 7px; border-radius: 5px;
    background: rgba(255,255,255,.16);
    font-family: inherit; font-size: .66rem;
    font-weight: 700; letter-spacing: 0; line-height: 1.4;
}
.sc-hint .sep { opacity: .35; }

/* ═══════════════════════════════════════════════════════════════
   5. SLIDE CONTAINER + CORNER BRACKETS
═══════════════════════════════════════════════════════════════ */
.sc-stage { position: absolute; inset: 0; z-index: 10; }
.sc-slide {
    position: absolute; inset: 0;
    width: 100%; height: 100%; max-width: 100%;
    box-sizing: border-box;
    padding: var(--sc-pt) var(--sc-px) var(--sc-pb);
    overflow: hidden;
    opacity: 0; visibility: hidden;
    transform: scale(1.02);
    transition: opacity .65s var(--sc-ease),
                transform .65s var(--sc-ease),
                visibility 0s linear .65s;
}
.sc-slide.is-active {
    opacity: 1; visibility: visible;
    transform: none;
    transition: opacity .65s var(--sc-ease),
                transform .65s var(--sc-ease),
                visibility 0s;
}

/* Corner brackets pada slide aktif */
.sc-slide::before,
.sc-slide::after {
    content: '';
    position: absolute;
    width: 34px; height: 34px;
    border: 1.5px solid rgba(15,31,75,.18);
    pointer-events: none;
    opacity: 0;
    transition: opacity .5s var(--sc-ease);
    z-index: 5;
}
.sc-slide::before {
    top: calc(var(--sc-pt) - 18px);
    left: calc(var(--sc-px) - 6px);
    border-right: 0; border-bottom: 0;
    border-radius: 8px 0 0 0;
}
.sc-slide::after {
    bottom: calc(var(--sc-pb) - 14px);
    right: calc(var(--sc-px) - 6px);
    border-left: 0; border-top: 0;
    border-radius: 0 0 8px 0;
}
.sc-slide.is-active::before,
.sc-slide.is-active::after {
    opacity: 1;
    animation: scCornerIn 1.1s var(--sc-ease) .35s both;
}
@keyframes scCornerIn {
    from { clip-path: inset(0 100% 100% 0); }
    to   { clip-path: inset(0 0 0 0); }
}

.sc-wrap {
    position: relative; z-index: 2;
    width: 100%; height: 100%; max-width: 100%;
    min-width: 0; min-height: 0;
    box-sizing: border-box;
}
.sc-wrap > * { min-width: 0; }
.sc-gap   { gap: clamp(1rem, 2.5vw, 2.5rem); }
.sc-gap-s { gap: clamp(.65rem, 1.5vw, 1.25rem); }

/* ═══════════════════════════════════════════════════════════════
   6. ENTRANCE ANIMATIONS
═══════════════════════════════════════════════════════════════ */
.sa-up    { --an: scUp; }
.sa-left  { --an: scLeft; }
.sa-right { --an: scRight; }
.sa-zoom  { --an: scZoom; }
.sa-grow  { --an: scGrow; }
.sc-slide.is-active .sa {
    animation-name: var(--an, scUp);
    animation-duration: .85s;
    animation-timing-function: cubic-bezier(.16, 1, .3, 1);
    animation-fill-mode: both;
    animation-delay: calc(var(--d, 0) * 1ms);
}
@keyframes scUp    { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: none; } }
@keyframes scLeft  { from { opacity: 0; transform: translateX(-28px); } to { opacity: 1; transform: none; } }
@keyframes scRight { from { opacity: 0; transform: translateX(28px); } to { opacity: 1; transform: none; } }
@keyframes scZoom  { from { opacity: 0; transform: scale(.9); } to { opacity: 1; transform: none; } }
@keyframes scGrow  { from { transform: scaleX(0); } to { transform: scaleX(1); } }
@keyframes scPop   { 0% { transform: scale(0); } 70% { transform: scale(1.18); } 100% { transform: scale(1); } }
@keyframes scSeg   { from { stroke-dasharray: 0 100; } }

/* ═══════════════════════════════════════════════════════════════
   7. TIPOGRAFI
═══════════════════════════════════════════════════════════════ */
.sc-eyebrow {
    display: inline-flex; align-items: center; gap: .55rem;
    padding: 0; background: none;
    color: var(--sc-red);
    font-size: clamp(.65rem, .95vw, .78rem);
    letter-spacing: .14em; text-transform: uppercase; font-weight: 700;
}
.sc-eyebrow::before {
    content: ''; display: inline-block;
    width: 0; height: 1.5px;
    background: currentColor; border-radius: 2px;
}
.sc-slide.is-active .sc-eyebrow::before {
    animation: scLineDraw .7s var(--sc-ease) .15s both;
}
@keyframes scLineDraw { to { width: 22px; } }

.sc-h1 {
    font-size: clamp(2.2rem, min(5.6vw, 9vh), 5.2rem);
    line-height: 1.02; font-weight: 800; letter-spacing: -.03em;
    color: var(--sc-navy);
}
.sc-h2 {
    font-size: clamp(1.5rem, min(3.4vw, 5.8vh), 3.2rem);
    line-height: 1.12; font-weight: 800; letter-spacing: -.025em;
    color: var(--sc-navy);
}
.sc-p {
    font-size: clamp(.85rem, min(1.3vw, 2.1vh), 1.2rem);
    line-height: 1.68; color: var(--sc-muted);
}
.sc-red { color: var(--sc-red); }
.sc-lbl {
    font-size: clamp(.65rem, .9vw, .8rem); font-weight: 600;
    color: #64748b; letter-spacing: .04em; text-transform: uppercase;
}
.sc-num {
    font-size: clamp(2.1rem, min(5.4vw, 9.5vh), 4.8rem);
    font-weight: 800; line-height: 1;
    letter-spacing: -.03em; font-variant-numeric: tabular-nums;
    display: flex; align-items: baseline; gap: .25rem;
    color: var(--sc-navy);
}
.sc-unit { font-size: clamp(.75rem, 1.2vw, 1.1rem); font-weight: 600; color: #64748b; }
.sc-pre  { font-size: clamp(1rem, 1.8vw, 1.7rem); color: #94a3b8; }
.sc-ico  {
    width: clamp(22px, 2.2vw, 28px); height: clamp(22px, 2.2vw, 28px);
    color: var(--sc-red); background: none; padding: 0;
}
.sc-slide.is-active .sc-ico {
    animation: scIconPulse 2.6s ease-in-out infinite;
    animation-delay: calc(var(--d, 0) * 1ms + 1.2s);
}
@keyframes scIconPulse {
    0%, 100% { transform: scale(1); }
    50%      { transform: scale(1.14); }
}

/* ═══════════════════════════════════════════════════════════════
   8. CARD + SHIMMER
═══════════════════════════════════════════════════════════════ */
.sc-card {
    position: relative;
    background: #ffffff;
    border: 1px solid #e8edf3;
    border-radius: 1.5rem;
    box-shadow: 0 4px 20px -8px rgba(15, 31, 75, 0.08),
                0 1px 3px rgba(15, 31, 75, 0.04);
    color: var(--sc-navy);
    overflow: hidden;
    transition: transform .35s var(--sc-ease),
                box-shadow .35s var(--sc-ease),
                border-color .35s var(--sc-ease);
}
.sc-card::before {
    content: '';
    position: absolute;
    top: 0; left: -80%;
    width: 60%; height: 100%;
    background: linear-gradient(105deg, transparent 30%, rgba(255,255,255,.55) 50%, transparent 70%);
    transform: skewX(-18deg);
    animation: scCardShimmer 5s ease-in-out infinite;
    pointer-events: none; z-index: 1;
}
@keyframes scCardShimmer {
    0%, 60% { left: -80%; }
    100%    { left: 140%; }
}
.sc-card > * { position: relative; z-index: 2; }
.sc-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px -12px rgba(15, 31, 75, 0.14),
                0 2px 6px rgba(15, 31, 75, 0.05);
    border-color: rgba(15, 31, 75, 0.12);
}

.sc-pill {
    display: inline-flex; align-items: center; gap: .45rem;
    padding: .5rem 1rem; border-radius: 9999px;
    background: rgba(255,255,255,.85);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(15,31,75,.08);
    color: var(--sc-navy);
    font-size: clamp(.68rem, .95vw, .82rem); font-weight: 600;
    box-shadow: 0 2px 8px -4px rgba(15,31,75,.08);
    transition: all .25s var(--sc-ease);
}
.sc-pill:hover {
    background: #fff; transform: translateY(-2px);
    box-shadow: 0 6px 16px -6px rgba(15,31,75,.14);
}

.sc-bar {
    height: 3px; border-radius: 999px; margin-top: 1rem;
    background: #e8edf3; overflow: hidden;
    position: relative;
}
.sc-bar > i {
    display: block; height: 100%;
    background: var(--sc-navy);
    transform-origin: left; border-radius: 999px;
    position: relative;
}
.sc-bar > i::after {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.6), transparent);
    animation: scBarShimmer 2s ease-in-out infinite;
}
@keyframes scBarShimmer {
    0%, 100% { transform: translateX(-100%); }
    50%      { transform: translateX(100%); }
}
.sc-slide.is-active .sc-bar > i {
    animation: scGrow 1.2s cubic-bezier(.16,1,.3,1) both;
    animation-delay: calc(var(--d, 0) * 1ms + 400ms);
}

/* ═══════════════════════════════════════════════════════════════
   9. SLIDE 1 — INTRO (Split Diagonal ala Hero Utama)
═══════════════════════════════════════════════════════════════ */
.sc-slide[data-slide="intro"] {
    background: #ffffff;
    color: var(--sc-navy);
}

/* Gambar di sisi kanan dengan potongan diagonal — tidak ada kabut putih */
.sc-hero-img {
    position: absolute;
    top: 0; right: 0; bottom: 0;
    left: auto;
    width: 65%;
    height: 100%;
    object-fit: cover;
    object-position: 60% 50%;
    transform-origin: 60% 50%;
    opacity: 1;
    filter: saturate(1.05) contrast(1.02) drop-shadow(-10px 0 24px rgba(15,31,75,.08));
    clip-path: polygon(25% 0, 100% 0, 100% 100%, 0% 100%);
    z-index: 0;
    animation: kenBurns 24s ease-in-out infinite alternate;
}

/* Matikan kabut putih di desktop */
.sc-hero-shade {
    display: none;
}

/* Area teks dikunci di sisi kiri putih */
.sc-slide[data-slide="intro"] .sc-wrap {
    position: relative;
    z-index: 2;
    max-width: min(36rem, 38vw) !important;
    margin-left: 0;
}

/* Corner bracket kanan bawah disesuaikan karena posisinya di atas foto */
.sc-slide[data-slide="intro"]::after {
    border-color: rgba(255,255,255,.45);
}

/* ── Mobile / tablet: gambar full, fade putih hanya di area teks ── */
@media (max-width: 1023px) {
    .sc-hero-img {
        width: 100%;
        clip-path: none;
        object-position: 70% center;
    }
    .sc-hero-shade {
        display: block;
        position: absolute; inset: 0;
        z-index: 1;
        background: linear-gradient(
            90deg,
            rgba(255,255,255,.98) 0%,
            rgba(255,255,255,.94) 55%,
            rgba(255,255,255,.55) 82%,
            rgba(255,255,255,.12) 100%
        );
    }
    .sc-slide[data-slide="intro"] .sc-wrap {
        max-width: 100% !important;
    }
}

/* Paragraf & pill tetap kontras */
.sc-slide[data-slide="intro"] .sc-p {
    color: #475569;
}
.sc-slide[data-slide="intro"] .sc-pill {
    background: rgba(255,255,255,.92);
    border: 1px solid rgba(15,31,75,.10);
    color: var(--sc-navy);
    box-shadow: 0 4px 14px -6px rgba(15,31,75,.14);
    animation: scPillBob 3.5s ease-in-out infinite;
}
.sc-slide[data-slide="intro"] .sc-pill:nth-child(1) { animation-delay: 0s; }
.sc-slide[data-slide="intro"] .sc-pill:nth-child(2) { animation-delay: -1.7s; }
@keyframes scPillBob {
    0%, 100% { transform: translateY(0); }
    50%      { transform: translateY(-5px); }
}

/* Shimmer judul tetap */
.sc-slide[data-slide="intro"] .sc-h1 {
    background: linear-gradient(110deg,
        var(--sc-navy) 0%, var(--sc-navy) 40%,
        #4a5b9f 50%, var(--sc-navy) 60%, var(--sc-navy) 100%);
    background-size: 300% 100%;
    -webkit-background-clip: text; background-clip: text;
    color: transparent; -webkit-text-fill-color: transparent;
    animation: scTitleShimmer 6s ease-in-out infinite;
}
@keyframes scTitleShimmer {
    0%, 100% { background-position: 100% 0; }
    50%      { background-position: 0% 0; }
}
.sc-slide[data-slide="intro"] .sc-h1 .sc-red {
    background: linear-gradient(110deg,
        var(--sc-red) 0%, var(--sc-red) 40%,
        #fb7185 50%, var(--sc-red) 60%, var(--sc-red) 100%);
    background-size: 300% 100%;
    -webkit-background-clip: text; background-clip: text;
    color: transparent; -webkit-text-fill-color: transparent;
    animation: scTitleShimmer 6s ease-in-out infinite;
    animation-delay: -1.2s;
}

/* ═══════════════════════════════════════════════════════════════
   10. SLIDE 4 — TIMELINE
═══════════════════════════════════════════════════════════════ */
.sc-slide[data-slide="history"] { background: transparent; color: var(--sc-navy); }
.sc-tl-item {
    position: relative; padding: 0 0 0 1.5rem;
    border-left: 1px solid #cbd5e1;
}
.sc-tl-dot {
    position: absolute; left: -6px; top: .25rem;
    width: 11px; height: 11px; border-radius: 9999px;
    background: var(--sc-red); border: 2px solid #fff;
    box-shadow: 0 0 0 3px rgba(225,29,72,.15);
}
.sc-slide.is-active .sc-tl-dot {
    animation: scPop .5s cubic-bezier(.34,1.56,.64,1) both,
               scDotPulse 2.2s ease-in-out infinite 0.8s;
    animation-delay: calc(var(--d, 0) * 1ms), calc(var(--d, 0) * 1ms + 800ms);
}
@keyframes scDotPulse {
    0%, 100% { box-shadow: 0 0 0 3px rgba(225,29,72,.15); }
    50%      { box-shadow: 0 0 0 8px rgba(225,29,72,0); }
}
.sc-tl-date {
    display: inline-block; padding: 0; background: none; border: none;
    color: var(--sc-red);
    font-size: clamp(.65rem, .9vw, .8rem);
    font-weight: 800; letter-spacing: .06em; text-transform: uppercase;
}
.sc-tl-title {
    margin-top: .35rem;
    font-size: clamp(.9rem, 1.35vw, 1.2rem);
    font-weight: 700; line-height: 1.25; color: var(--sc-navy);
}
.sc-tl-line { display: none; }
@media (min-width: 768px) {
    .sc-tl-item { padding: 2rem 0 0; border-left: 0; }
    .sc-tl-dot { left: 0; top: 0; }
    .sc-tl-line {
        display: block; position: absolute;
        top: 5px; left: 0; right: 0; height: 1px;
        background: linear-gradient(90deg,
            transparent 0%, #cbd5e1 5%, #cbd5e1 95%, transparent 100%);
        transform-origin: left;
    }
    .sc-tl-line::after {
        content: '';
        position: absolute; top: -1px; left: 0;
        width: 40px; height: 3px;
        background: linear-gradient(90deg, transparent, var(--sc-red), transparent);
        border-radius: 2px;
        animation: scLineSweep 4s ease-in-out infinite;
    }
    @keyframes scLineSweep {
        0%   { left: 0; opacity: 0; }
        10%  { opacity: 1; }
        90%  { opacity: 1; }
        100% { left: calc(100% - 40px); opacity: 0; }
    }
}

/* ═══════════════════════════════════════════════════════════════
   11. SLIDE 5 — SHAREHOLDERS
═══════════════════════════════════════════════════════════════ */
.sc-donut-wrap {
    position: relative;
    width: min(40vh, 66vw, 23rem);
    aspect-ratio: 1;
    border-radius: 9999px;
    padding: 14px;
    background: #ffffff;
    box-shadow: 0 24px 50px -20px rgba(15, 31, 75, 0.18),
                inset 0 0 0 1px #e8edf3;
}
.sc-donut-wrap::before {
    content: '';
    position: absolute; inset: -8px;
    border-radius: 9999px;
    background: conic-gradient(
        from 0deg,
        transparent 0deg,
        rgba(225,29,72,.28) 90deg,
        transparent 180deg,
        rgba(59,130,246,.28) 270deg,
        transparent 360deg);
    filter: blur(12px);
    animation: scHaloRotate 12s linear infinite;
    z-index: -1;
}
@keyframes scHaloRotate { to { transform: rotate(360deg); } }
.sc-donut-center {
    position: absolute; inset: 0;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    text-align: center; pointer-events: none;
}
.sc-donut-num {
    font-size: clamp(2.4rem, 5.2vw, 4.2rem);
    font-weight: 800; line-height: 1;
    letter-spacing: -.04em; color: #0f1f4b;
}
.sc-slide.is-active .sc-donut-num {
    animation: scNumPop 1s var(--sc-bounce) .6s both;
}
@keyframes scNumPop {
    0%   { opacity: 0; transform: scale(.4); }
    100% { opacity: 1; transform: scale(1); }
}
.sc-donut-lbl {
    margin-top: .35rem;
    font-size: clamp(.62rem, .85vw, .76rem);
    font-weight: 700; letter-spacing: .12em;
    text-transform: uppercase; color: #64748b; line-height: 1.3;
}
.sc-seg-arc {
    animation: scSeg 1.1s cubic-bezier(.16,1,.3,1) both;
    animation-delay: calc(var(--i, 0) * .2s + .3s);
}
.sc-owner-card {
    position: relative;
    padding: .8rem 1.05rem;
    background: #ffffff;
    border: 1px solid #e8edf3;
    border-radius: 1.1rem;
    box-shadow: 0 6px 18px -10px rgba(15, 31, 75, 0.1);
    overflow: hidden;
    transition: transform .3s var(--sc-ease),
                box-shadow .3s var(--sc-ease),
                border-color .3s var(--sc-ease);
}
.sc-owner-card::before {
    content: '';
    position: absolute; top: 0; left: -60%;
    width: 50%; height: 100%;
    background: linear-gradient(105deg, transparent 30%, rgba(255,255,255,.7) 50%, transparent 70%);
    transform: skewX(-18deg);
    animation: scCardShimmer 6s ease-in-out infinite;
    pointer-events: none;
}
.sc-owner-card:nth-child(1)::before { animation-delay: 0s; }
.sc-owner-card:nth-child(2)::before { animation-delay: 1.2s; }
.sc-owner-card:nth-child(3)::before { animation-delay: 2.4s; }
.sc-owner-card:nth-child(4)::before { animation-delay: 3.6s; }
.sc-owner-card:hover {
    transform: translateX(6px);
    box-shadow: 0 12px 28px -12px rgba(15, 31, 75, 0.18);
    border-color: rgba(15, 31, 75, 0.14);
}
.sc-owner-logo {
    display: flex; align-items: center; justify-content: center;
    flex: none;
    width: 3.6rem; height: 2.8rem;
    background: #f8fafc;
    border: 1px solid #e8edf3;
    border-radius: .8rem; padding: 5px;
    transition: all .3s var(--sc-ease);
}
.sc-owner-card:hover .sc-owner-logo {
    background: #fff;
    border-color: rgba(15, 31, 75, 0.12);
    transform: scale(1.06);
}
.sc-owner-logo img {
    max-height: 1.7rem; max-width: 2.8rem;
    width: auto; object-fit: contain;
}
.sc-owner-bar {
    height: 4px; border-radius: 999px; margin-top: .7rem;
    background: #f1f5f9; overflow: hidden;
}
.sc-owner-bar > i {
    display: block; height: 100%; border-radius: 999px;
    transform-origin: left;
}
.sc-slide.is-active .sc-owner-bar > i {
    animation: scGrow 1.2s cubic-bezier(.16, 1, .3, 1) both;
    animation-delay: calc(var(--d, 0) * 1ms + 350ms);
}

/* ═══════════════════════════════════════════════════════════════
   12. SLIDE 6 — GALLERY (LIGHT BENTO COLLAGE / MUNCUL-MUNCUL)
═══════════════════════════════════════════════════════════════ */
.sc-slide[data-slide="gallery"] {
    background: transparent;
    color: var(--sc-navy);
}
.sc-slide[data-slide="gallery"] .sc-h2 { color: var(--sc-navy); }
.sc-slide[data-slide="gallery"] .sc-p  { color: var(--sc-muted); }

.sc-gallery-wrap { display: flex; flex-direction: column; min-height: 0; }
.sc-gallery-head { flex: none; }

/* Grid collage */
.sc-photos {
    position: relative; inset: auto;
    flex: 1 1 auto; min-height: 0; width: 100%;
    margin-top: clamp(12px, 2vh, 20px);
    margin-bottom: clamp(12px, 2vh, 18px);
    display: grid;
    gap: clamp(8px, 1.1vw, 14px);
}

/* ── Layout adaptif per jumlah foto (bento, tidak gepeng) ── */
.sc-photos-1 {
    grid-template-columns: 1fr;
    grid-template-rows: 1fr;
    justify-items: center;
}
.sc-photos-1 > .sc-photo { width: min(100%, 920px); height: 100%; }

.sc-photos-2 {
    grid-template-columns: repeat(2, 1fr);
    grid-template-rows: 1fr;
}

/* 3 foto: kiri besar tinggi, kanan 2 tumpuk */
.sc-photos-3 {
    grid-template-columns: 1.45fr 1fr;
    grid-template-rows: repeat(2, minmax(0, 1fr));
}
.sc-photos-3 > .sc-photo:nth-child(1) { grid-column: 1; grid-row: 1 / span 2; }
.sc-photos-3 > .sc-photo:nth-child(2) { grid-column: 2; grid-row: 1; }
.sc-photos-3 > .sc-photo:nth-child(3) { grid-column: 2; grid-row: 2; }

/* 4 foto: kiri tinggi + kanan tengah 2 tumpuk + kanan tinggi */
.sc-photos-4 {
    grid-template-columns: 1.15fr 0.9fr 1.15fr;
    grid-template-rows: repeat(2, minmax(0, 1fr));
}
.sc-photos-4 > .sc-photo:nth-child(1) { grid-column: 1; grid-row: 1 / span 2; }
.sc-photos-4 > .sc-photo:nth-child(2) { grid-column: 2; grid-row: 1; }
.sc-photos-4 > .sc-photo:nth-child(3) { grid-column: 2; grid-row: 2; }
.sc-photos-4 > .sc-photo:nth-child(4) { grid-column: 3; grid-row: 1 / span 2; }

/* 5 foto: 2 baris, atas 2, bawah 3 */
.sc-photos-5 {
    grid-template-columns: repeat(6, 1fr);
    grid-template-rows: repeat(2, minmax(0, 1fr));
}
.sc-photos-5 > .sc-photo:nth-child(1) { grid-column: span 3; }
.sc-photos-5 > .sc-photo:nth-child(2) { grid-column: span 3; }
.sc-photos-5 > .sc-photo:nth-child(n+3) { grid-column: span 2; }

/* 6 foto: 3 x 2 */
.sc-photos-6 {
    grid-template-columns: repeat(3, 1fr);
    grid-template-rows: repeat(2, minmax(0, 1fr));
}

/* 7–8 foto: 4 x 2 */
.sc-photos-7, .sc-photos-8 {
    grid-template-columns: repeat(4, 1fr);
    grid-template-rows: repeat(2, minmax(0, 1fr));
}

/* 9–12 foto: 4 x 3 */
.sc-photos-9, .sc-photos-10, .sc-photos-11, .sc-photos-12 {
    grid-template-columns: repeat(4, 1fr);
    grid-template-rows: repeat(3, minmax(0, 1fr));
}

/* ── Card foto ── */
.sc-photo {
    position: relative; inset: auto; margin: 0;
    width: 100%; height: 100%;
    min-width: 0; min-height: 0;
    border-radius: clamp(12px, 1.3vw, 18px);
    overflow: hidden;
    opacity: 1; visibility: visible;
    background: #e2e8f0;
    border: 1.5px solid rgba(15,31,75,.10);
    box-shadow: 0 10px 26px -14px rgba(15,31,75,.28);
    transition: border-color .4s var(--sc-ease),
                box-shadow .4s var(--sc-ease),
                transform .4s var(--sc-ease);
    transform-origin: center;
}

/* Muncul satu per satu */
.sc-slide.is-active .sc-photo {
    animation: scPhotoPop .9s cubic-bezier(.22, 1.15, .36, 1) both;
    animation-delay: calc(var(--i, 0) * 150ms + 160ms);
}
@keyframes scPhotoPop {
    0%   { opacity: 0; transform: translateY(38px) scale(.82) rotate(-1.5deg); filter: blur(6px); }
    60%  { opacity: 1; filter: blur(0); }
    100% { opacity: 1; transform: translateY(0) scale(1) rotate(0); filter: blur(0); }
}

.sc-photo-media {
    width: 100%; height: 100%;
    overflow: hidden;
    transition: transform .55s var(--sc-ease);
}
.sc-photo img {
    width: 100%; height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
    transition: filter .45s ease, transform .6s var(--sc-ease);
    filter: saturate(1.02) brightness(1);
}

/* Gerak halus */
.sc-slide.is-active .sc-photo.kb-a img {
    animation: scCardKenA 14s ease-in-out infinite alternate;
}
.sc-slide.is-active .sc-photo.kb-b img {
    animation: scCardKenB 14s ease-in-out infinite alternate;
}
@keyframes scCardKenA {
    from { transform: scale(1.02); }
    to   { transform: scale(1.08) translate(0.8%, -0.6%); }
}
@keyframes scCardKenB {
    from { transform: scale(1.08) translate(-0.8%, 0.6%); }
    to   { transform: scale(1.02); }
}

/* Spotlight foto aktif (merah) */
.sc-photo.is-on {
    z-index: 4;
    border-color: var(--sc-red);
    box-shadow:
        0 0 0 2px rgba(225, 29, 72, .45),
        0 20px 44px -14px rgba(225, 29, 72, .38),
        0 0 36px -8px rgba(225, 29, 72, .28);
}
.sc-photo.is-on .sc-photo-media { transform: scale(1.04); }
.sc-photo.is-on img { filter: saturate(1.08) brightness(1.03); }

/* Gradient hanya tipis di bawah untuk badge */
.sc-photo::after {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(to top,
        rgba(15, 23, 42, .72) 0%,
        rgba(15, 23, 42, .16) 34%,
        transparent 62%);
    pointer-events: none; z-index: 1;
}

.sc-photo-badge {
    position: absolute;
    left: 10px; right: 10px; bottom: 8px;
    z-index: 2;
    display: flex; align-items: center; gap: .45rem;
    color: #fff;
    opacity: .88;
    transform: translateY(4px);
    transition: all .35s var(--sc-ease);
}
.sc-photo.is-on .sc-photo-badge,
.sc-photo:hover .sc-photo-badge {
    opacity: 1; transform: translateY(0);
}
.sc-photo-idx {
    display: inline-grid; place-items: center;
    padding: 2px 6px; border-radius: 6px;
    background: rgba(15, 23, 42, .55);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.25);
    font-size: 10px; font-weight: 800;
    letter-spacing: .05em; line-height: 1.4;
}
.sc-photo.is-on .sc-photo-idx {
    background: var(--sc-red);
    border-color: transparent;
}
.sc-photo-cap {
    font-size: clamp(.62rem, .85vw, .78rem);
    font-weight: 600;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    text-shadow: 0 1px 6px rgba(0,0,0,.55);
}

/* Caption bawah — versi terang */
.sc-gallery-copy { position: relative; z-index: 5; flex: none; }
.sc-gallery-copy-inner {
    display: flex; align-items: baseline;
    gap: clamp(.65rem, 1.8vw, 1.25rem);
    padding: .8rem 1.15rem;
    border-radius: 1.1rem;
    background: rgba(255, 255, 255, .88);
    backdrop-filter: blur(16px) saturate(160%);
    -webkit-backdrop-filter: blur(16px) saturate(160%);
    border: 1px solid #e2e8f0;
    box-shadow: 0 12px 30px -16px rgba(15, 31, 75, .2);
    min-height: 58px;
}
.sc-gallery-copy .sc-ptitle {
    margin: 0;
    font-size: clamp(.95rem, 1.5vw, 1.3rem);
    font-weight: 800;
    color: var(--sc-navy);
    letter-spacing: -.02em;
    flex: none;
}
.sc-gallery-copy .sc-pdesc {
    margin: 0;
    font-size: clamp(.76rem, 1vw, .92rem);
    color: var(--sc-muted);
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.sc-swap .sc-ptitle,
.sc-swap .sc-pdesc {
    animation: scUp .65s cubic-bezier(.16, 1, .3, 1) both;
}
.sc-swap .sc-pdesc { animation-delay: .07s; }

/* Counter — versi terang */
.sc-pcount {
    font-variant-numeric: tabular-nums;
    font-weight: 700;
    letter-spacing: .14em;
    color: var(--sc-red);
    font-size: clamp(.7rem, .95vw, .86rem);
    padding: .35rem .85rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, .9);
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 12px -6px rgba(15,31,75,.14);
    backdrop-filter: blur(10px);
}

/* Eyebrow di slide gallery jadi merah standar */
.sc-slide[data-slide="gallery"] .sc-eyebrow { color: var(--sc-red); }

/* Mobile */
@media (max-width: 768px) {
    .sc-gallery-copy-inner {
        flex-direction: column;
        gap: .25rem;
        padding: .65rem .9rem;
        min-height: 0;
    }
    .sc-photos-4 { grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(2, minmax(0, 1fr)); }
    .sc-photos-4 > .sc-photo { grid-column: auto !important; grid-row: auto !important; }
    .sc-photos-3 { grid-template-columns: 1fr; grid-template-rows: repeat(3, minmax(0, 1fr)); }
    .sc-photos-3 > .sc-photo { grid-column: auto !important; grid-row: auto !important; }
}

/* ═══════════════════════════════════════════════════════════════
   13. SLIDE 7 — ROUTES
═══════════════════════════════════════════════════════════════ */
.sc-pin { position: relative; }
.sc-pin i {
    display: block; border-radius: 9999px;
    border: 3px solid #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,.22);
    animation: scPop .5s cubic-bezier(.34,1.56,.64,1) both;
}
.sc-pin::after {
    content: '';
    position: absolute;
    left: 50%; top: 50%;
    width: 100%; height: 100%;
    transform: translate(-50%, -50%);
    border-radius: 9999px;
    border: 2px solid currentColor;
    opacity: 0;
    animation: scPinRipple 2.4s ease-out infinite;
    pointer-events: none;
}
@keyframes scPinRipple {
    0%   { transform: translate(-50%,-50%) scale(1); opacity: .5; }
    100% { transform: translate(-50%,-50%) scale(2.6); opacity: 0; }
}
.sc-route-line {
    stroke-dasharray: 6 8;
    animation: routeFlow 1.1s linear infinite;
}
.sc-tooltip {
    background: var(--sc-navy) !important;
    color: #fff !important; border: 0 !important;
    border-radius: 8px !important;
    box-shadow: 0 6px 18px rgba(15,23,42,.22) !important;
    padding: 4px 10px !important;
    font-weight: 600; font-size: 11px;
}
.sc-tooltip::before { display: none !important; }
.sc-route-name {
    font-size: clamp(1rem, 1.8vw, 1.5rem);
    font-weight: 700; line-height: 1.2;
    min-height: 1.2em; color: var(--sc-navy);
    animation: scRouteNameGlow 3s ease-in-out infinite;
}
@keyframes scRouteNameGlow {
    0%, 100% { text-shadow: 0 0 0 transparent; }
    50%      { text-shadow: 0 0 18px rgba(225,29,72,.25); }
}

/* ═══════════════════════════════════════════════════════════════
   14. SLIDE 8 — SPECS
═══════════════════════════════════════════════════════════════ */
.sc-spec-row { display: flex; align-items: baseline; gap: .75rem; }
.sc-spec-row .dots {
    flex: 1; border-bottom: 1px solid #e8edf3;
    transform: translateY(-4px); position: relative;
}
.sc-spec-row .dots::after {
    content: '';
    position: absolute; bottom: -1px; left: 0;
    width: 30%; height: 1px;
    background: linear-gradient(90deg, transparent, var(--sc-red), transparent);
    animation: scDotLine 3.4s ease-in-out infinite;
}
@keyframes scDotLine {
    0%   { left: 0; opacity: 0; }
    10%  { opacity: 1; }
    90%  { opacity: 1; }
    100% { left: 70%; opacity: 0; }
}
.sc-spec-row:nth-child(1) .dots::after { animation-delay: 0s; }
.sc-spec-row:nth-child(2) .dots::after { animation-delay: .4s; }
.sc-spec-row:nth-child(3) .dots::after { animation-delay: .8s; }
.sc-spec-row:nth-child(4) .dots::after { animation-delay: 1.2s; }
.sc-spec-row:nth-child(5) .dots::after { animation-delay: 1.6s; }
.sc-spec-val {
    font-size: clamp(1rem, 1.9vw, 1.7rem);
    font-weight: 700; font-variant-numeric: tabular-nums;
    color: var(--sc-navy);
}
.sc-slide[data-slide="specs"] .sc-card[style*="background:#1e295d"] { position: relative; }
.sc-slide[data-slide="specs"] .sc-card[style*="background:#1e295d"]::before {
    background: linear-gradient(105deg, transparent 30%, rgba(255,255,255,.14) 50%, transparent 70%);
    animation: scCardShimmer 4s ease-in-out infinite;
}
.sc-slide[data-slide="specs"] .sc-card[style*="background:#1e295d"]::after {
    content: '';
    position: absolute; inset: -2px;
    border-radius: 1.5rem;
    background: linear-gradient(135deg,
        rgba(225,29,72,.35), rgba(59,130,246,.35), rgba(225,29,72,.35));
    z-index: -1; filter: blur(18px); opacity: .6;
    animation: scGlowPulse 3s ease-in-out infinite;
}
@keyframes scGlowPulse {
    0%, 100% { opacity: .4; transform: scale(1); }
    50%      { opacity: .75; transform: scale(1.03); }
}

/* ═══════════════════════════════════════════════════════════════
   15. SLIDE 9 — CONTACT
═══════════════════════════════════════════════════════════════ */
.sc-map-frame {
    position: relative; border-radius: 1.5rem; overflow: hidden;
    border: 1px solid #e8edf3;
    box-shadow: 0 16px 40px -14px rgba(15, 31, 75, 0.18);
    min-height: 36vh;
}
.sc-map-frame iframe {
    position: absolute; inset: 0;
    width: 100%; height: 100%; border: 0;
    animation: scMapBreathe 20s ease-in-out infinite alternate;
}
@keyframes scMapBreathe {
    0%   { transform: scale(1); }
    100% { transform: scale(1.06); }
}
.sc-map-frame::after {
    content: '';
    position: absolute; inset: 0;
    border-radius: 1.5rem;
    box-shadow: inset 0 0 0 1px rgba(255,255,255,.35);
    pointer-events: none;
}
.sc-cta {
    display: inline-flex; align-items: center; gap: .6rem;
    padding: .9rem 1.7rem; border-radius: 9999px;
    background: var(--sc-red);
    color: #fff; font-weight: 700;
    font-size: clamp(.78rem, 1.1vw, .95rem);
    position: relative;
    box-shadow: 0 10px 28px -8px rgba(225, 29, 72, 0.5);
    transition: all .3s var(--sc-ease);
    cursor: pointer;
}
.sc-cta:hover {
    transform: translateY(-3px) scale(1.04);
    box-shadow: 0 16px 36px -10px rgba(225, 29, 72, 0.65);
}
.sc-cta::after {
    content: ''; position: absolute; inset: 0;
    border-radius: 9999px;
    box-shadow: 0 0 0 0 rgba(225,29,72,.7);
    animation: ringPulse 2.2s ease-out infinite;
}
@keyframes ringPulse {
    0%   { box-shadow: 0 0 0 0 rgba(225,29,72,.55); }
    100% { box-shadow: 0 0 0 22px rgba(225,29,72,0); }
}

/* ═══════════════════════════════════════════════════════════════
   16. SLIDE 2 — ABOUT
═══════════════════════════════════════════════════════════════ */
.sc-vm-box {
    position: relative;
    background: #ffffff;
    border: 1px solid #e8edf3;
    border-radius: 1.5rem;
    padding: clamp(1.5rem, 3vw, 2.5rem);
    box-shadow: 0 8px 24px -12px rgba(15, 31, 75, 0.1);
    overflow: hidden;
}
.sc-vm-box::before {
    content: '';
    position: absolute; top: 0; left: -60%;
    width: 50%; height: 100%;
    background: linear-gradient(105deg, transparent 30%, rgba(255,255,255,.6) 50%, transparent 70%);
    transform: skewX(-18deg);
    animation: scCardShimmer 7s ease-in-out infinite;
    pointer-events: none;
}
.sc-vm-tag {
    display: inline-block;
    font-size: 11px; font-weight: 700;
    letter-spacing: .16em; text-transform: uppercase;
    color: #e11d48;
    animation: scTagPulse 2.5s ease-in-out infinite;
}
@keyframes scTagPulse {
    0%, 100% { opacity: 1; }
    50%      { opacity: .65; }
}
.sc-vm-box .h-px { position: relative; overflow: visible; }
.sc-vm-box .h-px::after {
    content: '';
    position: absolute; top: 0; left: 0;
    width: 25%; height: 1px;
    background: linear-gradient(90deg, var(--sc-red), transparent);
    animation: scDividerSweep 3s ease-in-out infinite;
}
@keyframes scDividerSweep {
    0%, 100% { left: 0; opacity: 0; }
    10%      { opacity: 1; }
    90%      { opacity: 1; }
    100%     { left: 75%; opacity: 0; }
}

/* ═══════════════════════════════════════════════════════════════
   17. REDUCED MOTION
═══════════════════════════════════════════════════════════════ */
@media (prefers-reduced-motion: reduce) {
    .sc-bg, .sc-blob, .sc-orb, .sc-hero-img, .sc-route-line,
    .sc-hint, .sc-cta::after, .sc-card::before, .sc-owner-card::before,
    .sc-vm-box::before, .sc-donut-wrap::before, .sc-bar > i::after,
    .sc-ico, .sc-logo, .sc-pill, .sc-pin::after, .sc-route-name,
    .sc-map-frame iframe, .sc-tl-line::after, .sc-spec-row .dots::after,
    .sc-donut-num, .sc-pcount, .sc-vm-tag, .sc-eyebrow::before,
    .sc-tl-dot, .sc-slide.is-active .sc-photo,
    .sc-slide.is-active .sc-photo img,
    .sc-decor-grid, .sc-ring-1, .sc-ring-2,
    .sc-decor-shape, .sc-seg.is-current::after {
        animation: none !important;
    }
    .sc-slide { transition-duration: .01ms !important; }
    .sc-slide.is-active .sa { animation-duration: .01ms !important; }
}
</style>
@endpush

@section('content')

{{-- ═══════════════════════════════════════════════════════════════
     1. HERO SECTION — SPLIT WHITE / DIAGONAL IMAGE (ANIMATED)
═══════════════════════════════════════════════════════════════ --}}
<section class="pict-hero pt-32 pb-16 lg:pt-0 lg:pb-0">
    <div class="hero-split-wrapper">
        <img src="{{ asset('assets/images/harmoni.png') }}"
             alt="Patimban Port terminal"
             class="hero-bg-img"
             fetchpriority="high">
    </div>

    <div class="hero-content-wrap max-w-7xl mx-auto px-6 sm:px-8 lg:px-10 py-12 lg:py-0">
        <div class="grid lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-6 xl:col-span-5 flex flex-col justify-center space-y-6">
                <h1 class="hero-rise text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 leading-[1.1] tracking-tight" style="--d:100ms">
                    PATIMBAN<br>
                    INTERNATIONAL<br>
                    <span class="text-[#ec2029] text-shimmer">CAR TERMINAL</span>
                </h1>

                <p class="hero-rise text-slate-600 text-base sm:text-lg leading-relaxed max-w-md" style="--d:300ms">
                    Providing professional Cargo Handling services at Patimban Port with world-class smart logistics capabilities, operational excellence, and unmatched safety standards.
                </p>

                <div class="hero-rise pt-2 flex flex-wrap items-center gap-3" style="--d:500ms">
                    <a href="{{ url('/about') }}" class="inline-flex items-center gap-3 bg-[#ec2029] hover:bg-[#d11922] text-white px-6 py-3.5 text-sm font-bold transition-all duration-300 shadow-md hover:shadow-lg">
                        Learn More About PICT
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>

                    <button type="button" class="showcase-btn" data-showcase-open>
                        <span class="play-dot" aria-hidden="true">
                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                        </span>
                        Showcase Mode
                    </button>
                </div>
            </div>

            {{-- Kartu melayang di atas foto (desktop) --}}
            <div class="hidden lg:block lg:col-span-6 xl:col-span-7 relative min-h-[460px]" aria-hidden="true">
                <div class="hero-chip" style="top:6%; right:6%; --fd:0s">
                    <span class="hero-chip-num">200K</span>
                    <span class="hero-chip-lbl">units / year capacity</span>
                </div>
                <div class="hero-chip" style="top:46%; left:8%; --fd:-2s">
                    <span class="hero-chip-num">300 m</span>
                    <span class="hero-chip-lbl">Ro-Ro berth length</span>
                </div>
                <div class="hero-chip" style="bottom:6%; right:22%; --fd:-4s">
                    <span class="hero-chip-num">24/7</span>
                    <span class="hero-chip-lbl">CCTV surveillance</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
     2. STATS STRIP
═══════════════════════════════════════════════════════════════ --}}
@php
    $homeStats = [
        [
            'target' => '200', 'unit' => 'k units', 'label' => 'Vehicle Capacity',
            'icon'   => '<path d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>',
        ],
        [
            'target' => '600', 'unit' => 'k units', 'label' => 'Expansion Target',
            'icon'   => '<path d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/>',
        ],
        [
            'target' => '300', 'unit' => 'm', 'label' => 'Berth Length',
            'icon'   => '<path d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>',
        ],
        [
            'target' => '800', 'unit' => 'k units', 'label' => 'Planned Capacity (est.)', 'prefix' => '±',
            'icon'   => '<path d="M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5"/>',
        ],
    ];

    $marquee = [
        '200,000 CBU / year capacity',
        '300 m Ro-Ro berth',
        '-14.0 m water depth',
        '24/7 CCTV surveillance',
        'ISO certified operations',
        'Toyota Tsusho Group',
        'Patimban Port, Subang',
        'Best vehicle port in Asia',
    ];
@endphp

<section class="stats-strip-container max-w-7xl mx-auto px-4 sm:px-6 relative z-20" data-aos="zoom-in-up">
    <div class="bg-white rounded-2xl ring-1 ring-slate-200 shadow-[0_20px_40px_-20px_rgba(15,23,42,0.18)] p-6 sm:p-8
                grid grid-cols-2 md:grid-cols-4 gap-y-8 md:gap-y-0 md:divide-x md:divide-slate-200">
        @foreach($homeStats as $s)
            <div class="stat-cell px-2 md:px-8 md:first:pl-2 md:last:pr-2">
                <div class="flex items-center gap-2 text-slate-500">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                         stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        {!! $s['icon'] !!}
                    </svg>
                    <span class="text-xs sm:text-sm font-medium">{{ $s['label'] }}</span>
                </div>
                <p class="mt-3 flex items-baseline gap-1 text-[#26347a] tabular-nums">
                    @if(!empty($s['prefix']))
                        <span class="text-xl sm:text-2xl font-semibold text-slate-400">{{ $s['prefix'] }}</span>
                    @endif
                    <span class="stat-number text-4xl sm:text-5xl font-extrabold tracking-tight leading-none"
                          data-target="{{ $s['target'] }}">{{ $s['target'] }}</span>
                    <span class="text-sm sm:text-base font-semibold text-slate-400">{{ $s['unit'] }}</span>
                </p>
            </div>
        @endforeach
    </div>
</section>

{{-- ═══ MARQUEE TICKER ═══ --}}
<section class="marquee-strip" aria-label="PICT highlights">
    <div class="marquee-track" aria-hidden="true">
        @for($g = 0; $g < 2; $g++)
            <div class="marquee-group">
                @foreach($marquee as $m)
                    <span class="marquee-item">{{ $m }}</span>
                @endforeach
            </div>
        @endfor
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
     3. SHIPPING ROUTE NETWORK — LEAFLET.JS
═══════════════════════════════════════════════════════════════ --}}
<section class="py-20 bg-slate-50 relative overflow-hidden border-b border-slate-200" data-aos="fade-up">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-6 pb-4 border-b border-slate-200 gap-4">
            <div>
                <span class="eyebrow block mb-2">Global Connectivity</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Shipping Route Network</h2>
            </div>
        </div>

        <p class="text-slate-600 text-sm max-w-xl leading-relaxed mb-10">
            Patimban Port is seamlessly linked to domestic feeder channels and international deep-sea lanes connecting major Asian automotive hubs.
        </p>

        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
            {{-- Filter Buttons --}}
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 pb-5 mb-5 border-b border-slate-100">
                <div id="routeLegend" class="inline-flex p-1 bg-slate-100 rounded-xl gap-1 self-start sm:self-auto" role="tablist">
                    <button type="button" data-route="all"
                            class="route-filter-btn is-active flex items-center gap-2 text-xs font-bold rounded-lg px-4 py-2 transition-all duration-200">
                        <span class="w-2 h-2 rounded-full bg-red-600"></span>
                        <span>All Routes</span>
                    </button>
                    <button type="button" data-route="international"
                            class="route-filter-btn flex items-center gap-2 text-xs font-bold rounded-lg px-4 py-2 transition-all duration-200">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        <span>International</span>
                    </button>
                    <button type="button" data-route="domestic"
                            class="route-filter-btn flex items-center gap-2 text-xs font-bold rounded-lg px-4 py-2 transition-all duration-200">
                        <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                        <span>Domestic</span>
                    </button>
                </div>
            </div>

            {{-- Peta Leaflet --}}
            <div id="routeMap" class="w-full h-[500px] rounded-xl border border-slate-100 overflow-hidden"></div>

            {{-- Panel Info --}}
            <div class="mt-5 pt-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4">
                <div class="flex items-center gap-2 shrink-0">
                    <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                    <span id="routeInfoTitle" class="text-xs font-extrabold uppercase tracking-wider text-slate-700">
                        Patimban Port Comprehensive Network
                    </span>
                </div>
                <p id="routeInfoDesc" class="text-xs text-slate-500 leading-relaxed">
                    Displaying all combined active international deep-sea lanes and domestic feeder channels.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
     4. LOCATION & FACILITIES
═══════════════════════════════════════════════════════════════ --}}
<section class="py-20 lg:py-28 bg-stone-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">

        <div class="max-w-2xl" data-aos="fade-up">
            <h2 class="text-3xl sm:text-4xl font-semibold tracking-tight text-slate-900">
                Terminal Specifications
            </h2>
            <p class="mt-4 text-lg text-slate-600 leading-relaxed">
                An integrated vehicle terminal facility engineered to streamline
                domestic and international automotive supply chains.
            </p>
        </div>

        @php
            $featured = ['label' => 'Ro-Ro Berth', 'value' => '300', 'unit' => 'meters'];

            $specs = [
                ['label' => 'Water Depth',           'value' => '-14.0 m'],
                ['label' => 'Staging Yard Area',     'value' => '200,000 m²'],
                ['label' => 'Staging Yard Capacity', 'value' => '200,000 CBU / year'],
            ];

            $compliance = [
                '24/7 CCTV surveillance across all terminal zones',
                'ISO certified quality, environmental, and safety management',
            ];
        @endphp

        <div class="mt-12 grid grid-cols-1 md:grid-cols-5 gap-5">

            {{-- Angka utama --}}
            <div class="md:col-span-2 rounded-xl bg-blue-950 text-white p-8 flex flex-col justify-between min-h-[260px]" data-aos="fade-right" data-aos-delay="100">
                <p class="text-sm text-blue-200">{{ $featured['label'] }}</p>
                <div>
                    <span class="block text-7xl sm:text-8xl font-semibold tracking-tighter leading-none tabular-nums">
                        {{ $featured['value'] }}
                    </span>
                    <span class="mt-2 block text-blue-200">{{ $featured['unit'] }} of quay length</span>
                </div>
            </div>

            {{-- Daftar spesifikasi --}}
            <div class="md:col-span-3 rounded-xl bg-white ring-1 ring-slate-200 p-8 flex flex-col justify-center" data-aos="fade-left" data-aos-delay="200">
                <dl class="space-y-5">
                    @foreach($specs as $spec)
                        <div class="flex items-baseline gap-3">
                            <dt class="text-slate-600">{{ $spec['label'] }}</dt>
                            <span class="flex-1 border-b border-dotted border-slate-300 translate-y-[-4px]" aria-hidden="true"></span>
                            <dd class="text-lg font-semibold text-slate-900 tabular-nums">{{ $spec['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>

        {{-- Standar --}}
        <ul class="mt-8 flex flex-col md:flex-row md:flex-wrap gap-x-8 gap-y-3 text-sm text-slate-700" data-aos="fade-up" data-aos-delay="150">
            @foreach($compliance as $item)
                <li class="flex items-start gap-2">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-blue-800" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 10.5l4 4 8-9"/>
                    </svg>
                    <span>{{ $item }}</span>
                </li>
            @endforeach
        </ul>

    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
     5. MAP & GOOGLE ADDRESS
═══════════════════════════════════════════════════════════════ --}}
<section class="max-w-7xl mx-auto px-6 pt-10 pb-20 bg-white text-slate-800" data-aos="fade-up">
    <div class="grid lg:grid-cols-12 gap-14 items-start">
        <div class="lg:col-span-5 location-reveal space-y-6" data-aos="fade-right">
            <div>
                <span class="eyebrow block mb-2">Our Address</span>
                <h3 class="text-3xl font-extrabold text-slate-900 tracking-tight">Patimban Port Terminal</h3>
                <div class="mt-4 h-1 w-16 bg-[#ec2029] rounded-full"></div>
            </div>
            <p class="text-slate-600 leading-relaxed text-sm">
                Situated within the Patimban National Strategic Project zone in Subang Regency, offering optimized transit routes for automotive manufacturers.
            </p>
            <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 ring-1 ring-slate-200">
                <svg class="w-5 h-5 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                    <path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <div>
                    <h5 class="font-semibold text-slate-900 mb-1 text-sm">Port Location</h5>
                    <p class="text-slate-600 text-xs leading-relaxed">Patimban Port, Pusakanagara, Subang Regency, West Java, Indonesia</p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 location-reveal rounded-2xl overflow-hidden shadow-lg border border-slate-200 h-80 md:h-[420px] bg-slate-100" data-aos="fade-left">
            <iframe
                src="https://www.google.com/maps?q=Pelabuhan+Patimban,+Subang,+Jawa+Barat&z=15&t=k&output=embed"
                class="w-full h-full"
                style="border:0;"
                allowfullscreen
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Peta lokasi Patimban Port">
            </iframe>
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════════════
     6. TERMINAL GALLERY (PALING BAWAH) — HYBRID: AUTO-SCROLL + PARALLAX HOVER
═══════════════════════════════════════════════════════════════ --}}
<section id="gallerySection" class="py-20 bg-slate-50 border-t border-slate-200 overflow-hidden" data-aos="fade-up">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 mb-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-6 pb-4 border-b border-slate-200 gap-4">
            <div>
                <span class="eyebrow block mb-2">Terminal Gallery</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900">Operational Excellence in Action</h2>
            </div>
        </div>

        <p class="text-slate-600 text-sm max-w-xl">
            Direct documentation of vehicle loading and unloading activities, staging yard capacity, and high safety standards at PT Patimban International Car Terminal.
        </p>
    </div>

    <div class="w-full relative">

        {{-- Petunjuk geser khusus HP --}}
        <div id="swipeHint" class="md:hidden flex items-center justify-center gap-2 mb-4 text-xs font-semibold text-slate-500 animate-pulse transition-opacity duration-500">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
            <span>Swipe to see other images</span>
        </div>

        @php
            $galleryCount = $terminalGallery->count();

            $halfCount = ceil($galleryCount / 2);
            $rowOne = $terminalGallery->slice(0, $halfCount);
            $rowTwo = $terminalGallery->slice($halfCount);

            $renderRow = function($items, $rowClass) {
                if ($items->isEmpty()) return;
                $duplicatedItems = $items->concat($items)->concat($items);
                echo '<div class="hero-case-row ' . $rowClass . '">';
                foreach ($duplicatedItems as $index => $item) {
                    echo '<div class="hero-case-item">';
                    echo '  <div class="hero-case-gradient"></div>';
                    echo '  <img src="' . e($item->image_url) . '" alt="' . e($item->title) . '" loading="lazy">';
                    echo '  <div class="hero-case-content">';
                    echo '      <h3 class="text-lg font-bold leading-snug line-clamp-2">' . e($item->title) . '</h3>';
                    echo '      <p class="text-xs text-gray-300 line-clamp-2">' . e($item->description) . '</p>';
                    echo '      <div class="hero-case-tag bg-white/20 backdrop-blur-sm">Gallery</div>';
                    echo '  </div>';
                    echo '</div>';
                }
                echo '</div>';
            };
        @endphp

        @if($galleryCount > 0)
            <div class="hero-case-wrapper" id="galleryScrollArea">
                @php $renderRow($rowOne, 'is-one'); @endphp

                @if($rowTwo->isNotEmpty())
                    @php $renderRow($rowTwo, 'is-two'); @endphp
                @else
                    @php $renderRow($rowOne, 'is-two'); @endphp
                @endif
            </div>
        @else
            <div class="max-w-3xl mx-auto px-4">
                <div class="gallery-empty-state">
                    <svg class="w-10 h-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                    <p class="text-sm font-semibold text-slate-600">No gallery images yet</p>
                    <p class="text-xs text-slate-400 max-w-sm">Add images through the Admin Panel to display terminal operational documentation.</p>
                </div>
            </div>
        @endif
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
     8. SHOWCASE MODE — LIVING DECOR EDITION (FINAL)
═══════════════════════════════════════════════════════════════ --}}
@php
    $scPhotos = $terminalGallery->take(12)->values();
    $scGalleryMs = min(26000, max(9000, $scPhotos->count() * 3200));
    $scPhotoCount = $scPhotos->count();

    $scTimeline = [
        ['date' => '2018',          'title' => 'Port construction begins', 'desc' => 'A National Strategic Project, built in phases with ODA loan financing.'],
        ['date' => 'November 2021', 'title' => 'PICT established',         'desc' => 'Founded by the Toyota Tsusho Group to operate the vehicle terminal.'],
        ['date' => 'December 2021', 'title' => 'Operations begin',         'desc' => 'PICT took over the terminal from PT Pelabuhan Indonesia (Pelindo).'],
        ['date' => '30 June 2023',  'title' => 'Shareholding expanded',    'desc' => 'Toyofuji Shipping, NYK Line and Kamigumi joined the ownership.'],
        ['date' => 'Ongoing',       'title' => 'Capacity expansion',       'desc' => 'Facilities grow as later phases of Patimban Port are completed.'],
    ];

    $scShareholders = [
        ['name' => 'Toyota Tsusho Corporation',   'sector' => 'General trading',      'share' => 34, 'color' => '#26347a', 'logo' => 'assets/images/logo-toyota.png'],
        ['name' => 'Toyofuji Shipping Co., Ltd.', 'sector' => 'Marine transport',     'share' => 26, 'color' => '#ec2029', 'logo' => 'assets/images/toyofuji-logo.jpg'],
        ['name' => 'NYK Line',                    'sector' => 'Global shipping',      'share' => 25, 'color' => '#3b82f6', 'logo' => 'assets/images/nyk-logo.jpg'],
        ['name' => 'Kamigumi Co., Ltd.',          'sector' => 'Port and warehousing', 'share' => 15, 'color' => '#64748b', 'logo' => 'assets/images/logo-kamigumi.png'],
    ];
@endphp

<div id="showcase" class="sc" role="dialog" aria-modal="true" aria-label="PICT company showcase" aria-hidden="true" tabindex="-1">

    {{-- Ambient orbs --}}
    <div class="sc-orbs" aria-hidden="true">
        <span class="sc-orb"></span>
        <span class="sc-orb"></span>
        <span class="sc-orb"></span>
        <span class="sc-orb"></span>
    </div>

    {{-- Latar lembut --}}
    <div class="sc-bg" aria-hidden="true">
        <div class="sc-blob sc-b1"></div>
        <div class="sc-blob sc-b2"></div>
    </div>

    {{-- DECOR LAYER --}}
    <div class="sc-decor" aria-hidden="true">
        <div class="sc-decor-grid"></div>

        <svg class="sc-decor-ring sc-ring-1" viewBox="0 0 200 200" fill="none">
            <defs>
                <linearGradient id="scRingGrad1" x1="0" y1="0" x2="200" y2="200">
                    <stop offset="0%" stop-color="#e11d48" stop-opacity=".5"/>
                    <stop offset="100%" stop-color="#3b82f6" stop-opacity=".1"/>
                </linearGradient>
            </defs>
            <circle cx="100" cy="100" r="88" stroke="url(#scRingGrad1)" stroke-width="1.5" stroke-dasharray="8 12"/>
            <circle cx="100" cy="100" r="68" stroke="url(#scRingGrad1)" stroke-width="1" stroke-dasharray="3 9" opacity=".6"/>
        </svg>

        <svg class="sc-decor-ring sc-ring-2" viewBox="0 0 200 200" fill="none">
            <defs>
                <linearGradient id="scRingGrad2" x1="0" y1="0" x2="200" y2="200">
                    <stop offset="0%" stop-color="#3b82f6" stop-opacity=".4"/>
                    <stop offset="100%" stop-color="#e11d48" stop-opacity=".1"/>
                </linearGradient>
            </defs>
            <circle cx="100" cy="100" r="80" stroke="url(#scRingGrad2)" stroke-width="1.2" stroke-dasharray="5 10"/>
            <circle cx="100" cy="100" r="60" stroke="url(#scRingGrad2)" stroke-width="1" stroke-dasharray="2 6" opacity=".5"/>
        </svg>

        <div class="sc-decor-shape sc-tri-1"></div>
        <div class="sc-decor-shape sc-tri-2"></div>
        <div class="sc-decor-shape sc-diamond-1"></div>
        <div class="sc-decor-shape sc-diamond-2"></div>
    </div>

    {{-- Top Bar --}}
    <div class="sc-top">
        <div class="sc-brand">
            <img class="sc-logo" src="{{ asset('assets/images/pict.png') }}" alt="PICT">
            <span class="sc-brand-name">PT Patimban International Car Terminal</span>
        </div>
        <div class="sc-controls">
            <button type="button" class="sc-btn" data-sc="prev" aria-label="Previous slide" title="Previous (←)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <button type="button" class="sc-btn" data-sc="play" aria-label="Pause or play" title="Pause / Play (Space)">
                <svg class="ico-pause" viewBox="0 0 24 24" fill="currentColor"><path d="M7 5h4v14H7zM13 5h4v14h-4z"/></svg>
                <svg class="ico-play" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
            </button>
            <button type="button" class="sc-btn" data-sc="next" aria-label="Next slide" title="Next (→)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
            </button>
            <button type="button" class="sc-btn" data-sc="fs" aria-label="Toggle full screen" title="Fullscreen (F)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
            </button>
            <button type="button" class="sc-btn" data-sc="close" aria-label="Close showcase" title="Close (Esc)">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
    </div>

    {{-- Slides --}}
    <div class="sc-stage">

        {{-- ── 1. INTRO ── --}}
        <section class="sc-slide is-active" data-slide="intro" data-title="Welcome" data-duration="8000">
            <img class="sc-hero-img" src="{{ asset('assets/images/harmoni.png') }}" alt="">
            <div class="sc-hero-shade"></div>
            <div class="sc-wrap flex flex-col justify-center" style="max-width:60rem">
                <span class="sc-eyebrow sa sa-left" style="--d:100">Patimban Port · Subang, West Java</span>
                <h1 class="sc-h1 mt-4 sa sa-up" style="--d:250">
                    PATIMBAN<br>INTERNATIONAL<br><span class="sc-red">CAR TERMINAL</span>
                </h1>
                <p class="sc-p mt-5 max-w-2xl sa sa-up" style="--d:500">
                    Providing professional Cargo Handling services at Patimban Port with world-class smart logistics capabilities, operational excellence, and unmatched safety standards.
                </p>
                <div class="mt-6 flex flex-wrap gap-3 sa sa-up" style="--d:750">
                    <span class="sc-pill">Operating since December 2021</span>
                    <span class="sc-pill">Toyota Tsusho Group</span>
                </div>
            </div>
        </section>

        {{-- ── 2. ABOUT ── --}}
        <section class="sc-slide" data-slide="about" data-title="About PICT" data-duration="10000">
            <div class="sc-wrap grid items-center sc-gap lg:grid-cols-12">
                <div class="lg:col-span-7 min-w-0">
                    <span class="sc-eyebrow sa sa-left" style="--d:50">Company Profile</span>
                    <h2 class="sc-h2 mt-3 sa sa-up" style="--d:150">Indonesia's Strategic Gateway for Automotive Export and Import</h2>
                    <p class="sc-p mt-4 sa sa-up" style="--d:300">
                        PT Patimban International Car Terminal (PICT) is a vehicle terminal operator at Patimban Port, Subang Regency, West Java approximately 120 kilometers east of central Jakarta. Established in November 2021 by the Toyota Tsusho Group, PICT began operations in December 2021.
                    </p>
                    <p class="sc-p mt-3 hidden sm:block sa sa-up" style="--d:450">
                        Backed by a consortium of leading Japanese enterprises in automotive logistics and shipping, PICT is committed to delivering world-class vehicle handling services to support Indonesia's growing automotive industry.
                    </p>
                    <div class="mt-8 pt-6 border-t border-slate-200 grid grid-cols-3 gap-6 sa sa-up" style="--d:600">
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-widest text-slate-400">Established</div>
                            <div class="mt-1 font-bold text-[#0f1f4b]" style="font-size:clamp(.95rem,1.5vw,1.3rem)">Nov 2021</div>
                        </div>
                        <div class="border-l border-slate-200 pl-6">
                            <div class="text-[11px] font-semibold uppercase tracking-widest text-slate-400">Operations</div>
                            <div class="mt-1 font-bold text-[#0f1f4b]" style="font-size:clamp(.95rem,1.5vw,1.3rem)">Dec 2021</div>
                        </div>
                        <div class="border-l border-slate-200 pl-6">
                            <div class="text-[11px] font-semibold uppercase tracking-widest text-slate-400">From Jakarta</div>
                            <div class="mt-1 font-bold text-[#0f1f4b]" style="font-size:clamp(.95rem,1.5vw,1.3rem)">±120 km</div>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-5 min-w-0">
                    <div class="sc-vm-box sa sa-right" style="--d:350">
                        <div class="sc-vm-item">
                            <span class="sc-vm-tag">01 · Vision</span>
                            <p class="mt-2 font-bold leading-snug text-[#0f1f4b]" style="font-size:clamp(1.1rem,1.9vw,1.5rem)">
                                Becoming the best vehicle port in Asia.
                            </p>
                        </div>
                        <div class="h-px bg-slate-200 my-6"></div>
                        <div class="sc-vm-item">
                            <span class="sc-vm-tag" style="color:#0f1f4b">02 · Mission</span>
                            <p class="mt-2 leading-relaxed text-slate-600" style="font-size:clamp(.88rem,1.25vw,1.08rem)">
                                Delivering customers' vehicles to end users with the highest quality and to their satisfaction.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ── 3. KEY FIGURES ── --}}
        <section class="sc-slide" data-slide="figures" data-title="Key Figures" data-duration="8000">
            <div class="sc-wrap flex flex-col justify-center">
                <span class="sc-eyebrow sa sa-left" style="--d:50">Key Figures</span>
                <h2 class="sc-h2 mt-3 sa sa-up" style="--d:200">Built for scale</h2>
                <div class="mt-6 grid grid-cols-2 lg:grid-cols-4 sc-gap-s">
                    @foreach($homeStats as $s)
                        <div class="sc-card p-5 sa sa-zoom" style="--d:{{ 400 + $loop->index * 200 }}">
                            <svg class="sc-ico" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $s['icon'] !!}</svg>
                            <div class="sc-lbl mt-3">{{ $s['label'] }}</div>
                            <div class="sc-num mt-2">
                                @if(!empty($s['prefix']))<span class="sc-pre">{{ $s['prefix'] }}</span>@endif
                                <span data-count="{{ $s['target'] }}">0</span>
                                <span class="sc-unit">{{ $s['unit'] }}</span>
                            </div>
                            <div class="sc-bar"><i style="--d:{{ $loop->index * 200 }}"></i></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ── 4. HISTORY ── --}}
        <section class="sc-slide" data-slide="history" data-title="History" data-duration="10000">
            <div class="sc-wrap flex flex-col justify-center">
                <span class="sc-eyebrow sa sa-left" style="--d:50">History</span>
                <h2 class="sc-h2 mt-3 sa sa-up" style="--d:200">From a National Strategic Project to a world-class terminal</h2>
                <ol class="relative mt-8 grid gap-4 md:grid-cols-5 md:gap-6">
                    <span class="sc-tl-line sa sa-grow" style="--d:300" aria-hidden="true"></span>
                    @foreach($scTimeline as $t)
                        <li class="sc-tl-item sa sa-up" style="--d:{{ 500 + $loop->index * 350 }}">
                            <i class="sc-tl-dot" style="--d:{{ 500 + $loop->index * 350 }}" aria-hidden="true"></i>
                            <span class="sc-tl-date">{{ $t['date'] }}</span>
                            <div class="sc-tl-title">{{ $t['title'] }}</div>
                            <p class="sc-p mt-1 hidden sm:block" style="font-size:clamp(.72rem,1.05vw,1rem)">{{ $t['desc'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- ── 5. SHAREHOLDERS ── --}}
        <section class="sc-slide" data-slide="owners" data-title="Shareholders" data-duration="9000">
            <div class="sc-wrap grid items-center sc-gap lg:grid-cols-12">
                <div class="lg:col-span-5 flex flex-col items-center justify-center sa sa-zoom" style="--d:150">
                    <div class="sc-donut-wrap">
                        <svg viewBox="0 0 42 42" class="h-full w-full" style="transform:rotate(-90deg)" aria-hidden="true">
                            <circle cx="21" cy="21" r="15.9155" fill="transparent" stroke="#e8edf3" stroke-width="3.6"></circle>
                            @php $scOffset = 0; $scCap = 3.6; $scSpace = 1.4; @endphp
                            @foreach($scShareholders as $c)
                                @php $dash = max(0, $c['share'] - $scSpace); @endphp
                                <circle cx="21" cy="21" r="15.9155" fill="transparent"
                                        stroke="{{ $c['color'] }}" stroke-width="{{ $scCap }}" stroke-linecap="butt"
                                        stroke-dasharray="{{ $dash }} {{ 100 - $dash }}"
                                        stroke-dashoffset="{{ -$scOffset }}"
                                        class="sc-seg-arc" style="--i:{{ $loop->index }}"></circle>
                                @php $scOffset += $c['share']; @endphp
                            @endforeach
                        </svg>
                        <div class="sc-donut-center">
                            <span class="sc-donut-num">4</span>
                            <span class="sc-donut-lbl">Japanese<br>Shareholders</span>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-wrap justify-center gap-x-4 gap-y-1.5">
                        @foreach($scShareholders as $c)
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-600">
                                <i class="h-2.5 w-2.5 rounded-full" style="background:{{ $c['color'] }}"></i>
                                {{ $c['share'] }}%
                            </span>
                        @endforeach
                    </div>
                </div>
                <div class="lg:col-span-7 flex flex-col justify-center min-h-0">
                    <span class="sc-eyebrow sa sa-left" style="--d:50">Ownership</span>
                    <h2 class="sc-h2 mt-2 mb-4 sa sa-up" style="--d:150">A consortium of leading Japanese enterprises</h2>
                    <div class="grid gap-2.5">
                        @foreach($scShareholders as $c)
                            <div class="sc-owner-card sa sa-right" style="--d:{{ 300 + $loop->index * 180 }}">
                                <div class="flex items-center gap-3.5">
                                    <span class="sc-owner-logo">
                                        <img src="{{ asset($c['logo']) }}" alt="{{ $c['name'] }}" loading="lazy" decoding="async">
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <div class="truncate font-bold text-[#0f1f4b]" style="font-size:clamp(.82rem,1.25vw,1.05rem)">{{ $c['name'] }}</div>
                                        <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">{{ $c['sector'] }}</div>
                                    </div>
                                    <div class="shrink-0 text-right font-extrabold tabular-nums" style="color:{{ $c['color'] }}; font-size:clamp(1.15rem,1.9vw,1.65rem)">
                                        {{ $c['share'] }}<span class="text-xs font-bold opacity-70">%</span>
                                    </div>
                                </div>
                                <div class="sc-owner-bar">
                                    <i style="width:{{ $c['share'] * 2.5 }}%; background:{{ $c['color'] }}; --d:{{ $loop->index * 180 }}"></i>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

       {{-- ── 6. GALLERY (Collage Bento — foto muncul satu per satu) ── --}}
@if($scPhotos->isNotEmpty())
@php $firstPhoto = $scPhotos->first(); @endphp
<section class="sc-slide sc-slide-photo" data-slide="gallery" data-title="Gallery" data-duration="{{ $scGalleryMs }}">
    <div class="sc-wrap sc-gallery-wrap flex flex-col">

        <div class="sc-gallery-head flex items-end justify-between gap-4 shrink-0">
            <div>
                <span class="sc-eyebrow sa sa-left" style="--d:80">Terminal Gallery</span>
                <h2 class="sc-h2 mt-2 sa sa-up" style="--d:160">Inside Patimban Terminal</h2>
            </div>
            <div id="scPhotoCount" class="sc-pcount shrink-0 sa sa-right" style="--d:220">
                01 / {{ str_pad($scPhotoCount, 2, '0', STR_PAD_LEFT) }}
            </div>
        </div>

        <div class="sc-photos sc-photos-{{ min($scPhotoCount, 12) }}" aria-hidden="true">
            @foreach($scPhotos as $p)
                <figure class="sc-photo {{ $loop->odd ? 'kb-a' : 'kb-b' }}"
                        style="--i:{{ $loop->index }}"
                        data-title="{{ $p->title ?: 'Terminal Operation' }}"
                        data-desc="{{ $p->description ?: 'Operational view at Patimban International Car Terminal.' }}">
                    <div class="sc-photo-media">
                        <img src="{{ $p->image_url }}" alt="{{ $p->title }}" decoding="async">
                    </div>
                    <figcaption class="sc-photo-badge">
                        <span class="sc-photo-idx">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="sc-photo-cap">{{ $p->title ?: 'Terminal Operation' }}</span>
                    </figcaption>
                </figure>
            @endforeach
        </div>

        <div id="scPhotoCopy" class="sc-gallery-copy shrink-0">
            <div class="sc-gallery-copy-inner">
                <h3 id="scPhotoTitle" class="sc-ptitle">{{ $firstPhoto->title ?: 'Terminal Operation' }}</h3>
                <p id="scPhotoDesc" class="sc-pdesc">{{ $firstPhoto->description ?: 'Operational view at Patimban International Car Terminal.' }}</p>
            </div>
        </div>

    </div>
</section>
@endif

        {{-- ── 7. SHIPPING ROUTES ── --}}
        <section class="sc-slide" data-slide="routes" data-title="Shipping Routes" data-duration="12000">
            <div class="sc-wrap grid sc-gap lg:grid-cols-12" style="grid-template-rows:auto minmax(0,1fr)">
                <div class="lg:col-span-4 flex flex-col justify-center min-h-0">
                    <span class="sc-eyebrow sa sa-left" style="--d:50">Global Connectivity</span>
                    <h2 class="sc-h2 mt-3 sa sa-up" style="--d:200">Shipping Route Network</h2>
                    <p class="sc-p mt-3 hidden sm:block sa sa-up" style="--d:350">Domestic feeder channels and international deep-sea lanes connecting major Asian automotive hubs.</p>
                    <div class="mt-5 grid grid-cols-2 sc-gap-s sa sa-up" style="--d:500">
                        <div class="sc-card p-4">
                            <div class="sc-lbl">International</div>
                            <div class="sc-num mt-1" style="font-size:clamp(1.6rem,4vw,3.2rem)"><span id="scIntl" data-count="0">0</span></div>
                        </div>
                        <div class="sc-card p-4">
                            <div class="sc-lbl">Domestic</div>
                            <div class="sc-num mt-1" style="font-size:clamp(1.6rem,4vw,3.2rem)"><span id="scDom" data-count="0">0</span></div>
                        </div>
                    </div>
                    <div class="sc-card p-4 mt-4 sa sa-up" style="--d:700">
                        <div class="sc-lbl">Now connecting</div>
                        <div id="scRouteName" class="sc-route-name mt-1">Patimban Port</div>
                        <div id="scRouteMeta" class="sc-lbl mt-1">&nbsp;</div>
                    </div>
                </div>
                <div class="lg:col-span-8 relative min-h-[36vh] lg:min-h-0 rounded-3xl overflow-hidden sa sa-zoom shadow-lg" style="--d:300;border:1px solid #e8edf3">
                    <div id="scMap" class="absolute inset-0"></div>
                </div>
            </div>
        </section>

        {{-- ── 8. SPECIFICATIONS ── --}}
        <section class="sc-slide" data-slide="specs" data-title="Specifications" data-duration="9000">
            <div class="sc-wrap flex flex-col justify-center">
                <span class="sc-eyebrow sa sa-left" style="--d:50">Terminal Specifications</span>
                <h2 class="sc-h2 mt-3 sa sa-up" style="--d:200">An integrated vehicle terminal facility</h2>
                <div class="mt-6 grid items-stretch sc-gap-s lg:grid-cols-5">
                    <div class="sc-card lg:col-span-2 p-6 flex flex-col justify-between sa sa-zoom" style="--d:400;background:#1e295d;color:#fff;border-color:#1e295d">
                        <span class="sc-lbl" style="color:#cbd5e1">{{ $featured['label'] }}</span>
                        <div>
                            <div class="sc-num" style="font-size:clamp(3rem,min(10vw,16vh),8rem);color:#fff"><span data-count="{{ $featured['value'] }}">0</span></div>
                            <div class="sc-p mt-1" style="color:#e2e8f0">{{ $featured['unit'] }} of quay length</div>
                        </div>
                    </div>
                    <div class="sc-card lg:col-span-3 p-6 flex flex-col justify-center sa sa-right" style="--d:600">
                        <div class="grid" style="gap:clamp(.8rem,2.4vh,1.6rem)">
                            @foreach($specs as $spec)
                                <div class="sc-spec-row">
                                    <span class="sc-p">{{ $spec['label'] }}</span>
                                    <span class="dots" aria-hidden="true"></span>
                                    <span class="sc-spec-val">{{ $spec['value'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="mt-5 flex flex-wrap gap-3 sa sa-up" style="--d:900">
                    @foreach($compliance as $item)
                        <span class="sc-pill">✓ {{ $item }}</span>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ── 9. LOCATION & CONTACT ── --}}
        <section class="sc-slide" data-slide="contact" data-title="Contact" data-duration="10000">
            <div class="sc-wrap grid items-center sc-gap lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <span class="sc-eyebrow sa sa-left" style="--d:50">Our Address</span>
                    <h2 class="sc-h2 mt-3 sa sa-up" style="--d:200">Ready to Partner with <span class="sc-red">PICT?</span></h2>
                    <p class="sc-p mt-4 sa sa-up" style="--d:400">
                        Inquire about terminal tariffs, berthing schedules, and automotive handling solutions.
                    </p>
                    <div class="sc-card p-4 mt-5 sa sa-up" style="--d:600">
                        <div class="sc-lbl">Port Location</div>
                        <div class="mt-1 font-bold text-[#1e295d]" style="font-size:clamp(.85rem,1.4vw,1.15rem)">Patimban Port, Pusakanagara, Subang Regency, West Java, Indonesia</div>
                    </div>
                    <div class="mt-5 sa sa-zoom" style="--d:800">
                        <span class="sc-cta">Contact us info@pict.co.id</span>
                    </div>
                </div>
                <div class="lg:col-span-7 sc-map-frame sa sa-zoom" style="--d:300">
                    <iframe data-src="https://www.google.com/maps?q=Pelabuhan+Patimban,+Subang,+Jawa+Barat&z=15&t=k&output=embed"
                            referrerpolicy="no-referrer-when-downgrade" title="Peta lokasi Patimban Port"></iframe>
                </div>
            </div>
        </section>

    </div>

    {{-- Bottom Nav --}}
    <div class="sc-bottom" id="scBar"></div>

    {{-- Hint --}}
    <div class="sc-hint" id="scHint">
        <kbd>←</kbd> <kbd>→</kbd> navigate
        <span class="sep">·</span>
        <kbd>Space</kbd> pause
        <span class="sep">·</span>
        <kbd>F</kbd> fullscreen
    </div>
</div>

<!-- /jdjdjkad -->
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/i18n-iso-countries@7.7.0/dist/i18n-iso-countries.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/i18n-iso-countries@7.7.0/langs/en.min.js"></script>

<script>
/* ═══ DATA RUTE (dipakai halaman utama & Showcase Mode) ═══ */
window.__pictRoutes = @json($shippingRoutes ?? []);

/* ═══ HELPER ═══ */
function nearestLng(lng, ref) {
    while (lng - ref > 180)  lng -= 360;
    while (lng - ref < -180) lng += 360;
    return lng;
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, ch => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[ch]));
}

function flagCodeFromEmoji(str) {
    const cps = [...str]
        .map(c => c.codePointAt(0))
        .filter(cp => cp >= 0x1F1E6 && cp <= 0x1F1FF);
    if (cps.length < 2) return null;
    return String.fromCharCode(cps[0] - 0x1F1E6 + 65, cps[1] - 0x1F1E6 + 65).toLowerCase();
}

function flagImg(code) {
    return `<img src="https://flagcdn.com/24x18/${code}.png" alt="${code}" style="width:24px;height:auto;border-radius:2px;">`;
}

window.initHomeScripts = function() {
    if (typeof AOS !== 'undefined') {
        AOS.init({ duration: 900, easing: 'ease-out-cubic', once: true, offset: 120 });
    }

    // Stats Counter
    document.querySelectorAll('.stat-number').forEach(el => {
        const target = parseInt(el.dataset.target, 10);
        if (isNaN(target)) return;
        const duration = 1500;
        const start = performance.now();

        const tick = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.floor(eased * target).toLocaleString();
            if (progress < 1) requestAnimationFrame(tick);
            else el.textContent = target.toLocaleString();
        };
        requestAnimationFrame(tick);
    });

    /* ═══════════════════════════════════════════════════════════════
       HYBRID GALLERY INTERACTION (STRICT CLAMPED PARALLAX)
    ═══════════════════════════════════════════════════════════════ */
    const gallerySection = document.getElementById('gallerySection');
    const galleryScrollArea = document.getElementById('galleryScrollArea');

    const swipeHint = document.getElementById('swipeHint');
    if (galleryScrollArea && swipeHint) {
        galleryScrollArea.addEventListener('touchstart', function() {
            swipeHint.style.opacity = '0';
            setTimeout(() => { swipeHint.style.display = 'none'; }, 500);
        }, { once: true });

        galleryScrollArea.addEventListener('scroll', function() {
            if (swipeHint.style.display !== 'none') {
                swipeHint.style.opacity = '0';
                setTimeout(() => { swipeHint.style.display = 'none'; }, 500);
            }
        }, { once: true });
    }

    if (gallerySection && galleryScrollArea) {
        const rowOne = galleryScrollArea.querySelector('.is-one');
        const rowTwo = galleryScrollArea.querySelector('.is-two');

        let isHovering = false;

        if (rowOne) rowOne.classList.add('is-auto-animate');
        if (rowTwo) rowTwo.classList.add('is-auto-animate');

        galleryScrollArea.addEventListener('mouseenter', () => {
            isHovering = true;

            [rowOne, rowTwo].forEach(row => {
                if (!row) return;
                const matrix = new WebKitCSSMatrix(window.getComputedStyle(row).transform);
                row.classList.remove('is-auto-animate');
                row.style.transition = 'none';
                row.style.transform = `translateX(${matrix.m41}px)`;
                requestAnimationFrame(() => {
                    row.style.transition = 'transform 0.1s linear';
                });
            });
        });

        galleryScrollArea.addEventListener('mouseleave', () => {
            isHovering = false;

            [rowOne, rowTwo].forEach(row => {
                if (!row) return;
                row.style.transform = '';
                row.style.transition = '';
                row.classList.add('is-auto-animate');
            });
        });

        function updateGalleryParallax() {
            if (window.innerWidth >= 1024 && isHovering) {
                const viewportCenter = window.innerHeight / 2;
                const rect = gallerySection.getBoundingClientRect();
                const distanceFromCenter = (rect.top + rect.height / 2) - viewportCenter;

                let translateX = distanceFromCenter * 0.3;
                translateX = Math.max(-400, Math.min(400, translateX));

                if (rowOne) rowOne.style.transform = `translateX(${translateX}px)`;
                if (rowTwo) rowTwo.style.transform = `translateX(${-translateX}px)`;
            }
        }

        window.addEventListener('scroll', updateGalleryParallax, { passive: true });
    }

    // Cegah inisialisasi ganda map saat pindah halaman
    if (window.myRouteMap) {
        window.myRouteMap.remove();
        window.myRouteMap = null;
    }

    const routesData = window.__pictRoutes;

    if (!Array.isArray(routesData) || routesData.length === 0) {
        return;
    }

    const mapEl = document.getElementById('routeMap');
    if (!mapEl) {
        setTimeout(window.initHomeScripts, 100);
        return;
    }

    window.myRouteMap = L.map('routeMap', {
        scrollWheelZoom: false,
        worldCopyJump: true,
        minZoom: 2,
    }).setView([10, 120], 3);

    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles © Esri',
        maxZoom: 19,
    }).addTo(window.myRouteMap);

    const parsedRoutes = routesData
        .filter(r => r && r.latitude !== null && r.latitude !== '' && r.longitude !== null && r.longitude !== '')
        .map(r => ({
            ...r,
            latitude: parseFloat(r.latitude),
            longitude: parseFloat(r.longitude),
        }))
        .filter(r => !isNaN(r.latitude) && !isNaN(r.longitude));

    if (parsedRoutes.length === 0) return;

    const hubRaw = parsedRoutes.find(r => r.category === 'hub');
    const refLng = hubRaw ? hubRaw.longitude : 108;

    const validRoutes = parsedRoutes.map(r => ({
        ...r,
        mapLng: nearestLng(r.longitude, refLng),
    }));

    const hub = validRoutes.find(r => r.category === 'hub');
    const linesLayer = L.layerGroup().addTo(window.myRouteMap);
    const markersLayer = L.layerGroup().addTo(window.myRouteMap);

    function markerColor(category) {
        if (category === 'hub') return '#EC2029';
        if (category === 'domestic') return '#0EA5E9';
        return '#F59E0B';
    }

    const markerRefs = [];
    const lineRefs = [];

    if (hub) {
        validRoutes.forEach(route => {
            if (route.category === 'hub') return;
            try {
                const line = L.polyline(
                    [[hub.latitude, hub.mapLng], [route.latitude, route.mapLng]],
                    { color: route.color || markerColor(route.category), weight: 2, dashArray: '6 4', opacity: 0.7, className: 'route-flow' }
                );
                line.addTo(linesLayer);
                lineRefs.push({ line, category: route.category });
            } catch (e) {
                console.warn("Gagal menggambar garis:", e);
            }
        });
    }

    function resolveFlagHtml(route) {
        if (route.flag && typeof route.flag === 'string' && route.flag.trim() !== '') {
            const raw = route.flag.trim();
            const emojiCode = flagCodeFromEmoji(raw);
            if (emojiCode) return flagImg(emojiCode);
            if (/^[A-Za-z]{2,3}$/.test(raw)) return flagImg(raw.toLowerCase());
        }

        let flagCode = 'id';
        if (route.country && typeof countries !== 'undefined' && typeof countries.getAlpha2Code === 'function') {
            try {
                const iso = countries.getAlpha2Code(route.country, 'en');
                if (iso) flagCode = iso.toLowerCase();
            } catch (e) {}
        }
        if (flagCode === 'id' && route.country) {
            const c = route.country.toLowerCase();
            if (c.includes('hong kong')) flagCode = 'hk';
            else if (c.includes('malaysia')) flagCode = 'my';
            else if (c.includes('singapore')) flagCode = 'sg';
            else if (c.includes('thailand')) flagCode = 'th';
            else if (c.includes('japan')) flagCode = 'jp';
            else if (c.includes('china')) flagCode = 'cn';
            else if (c.includes('philippines')) flagCode = 'ph';
            else if (c.includes('vietnam')) flagCode = 'vn';
            else if (c.includes('korea')) flagCode = 'kr';
            else if (c.includes('australia')) flagCode = 'au';
            else if (c.includes('united states') || c === 'usa' || c === 'us') flagCode = 'us';
            else if (c.includes('netherlands')) flagCode = 'nl';
            else if (c.includes('united kingdom') || c === 'uk') flagCode = 'gb';
            else if (c.includes('india')) flagCode = 'in';
            else if (c.includes('emirates') || c === 'uae') flagCode = 'ae';
            else if (c.includes('mexico') || c.includes('meksiko')) flagCode = 'mx';
            else if (c.includes('brunei')) flagCode = 'bn';
        }

        return flagImg(flagCode);
    }

    validRoutes.forEach(route => {
        try {
            const color = route.color || markerColor(route.category);
            const isHub = route.category === 'hub';

            const icon = L.divIcon({
                className: 'custom-marker',
                html: `
                    <div style="position:relative;">
                        <div style="width: ${isHub ? 24 : 16}px;height: ${isHub ? 24 : 16}px;background: ${color};border: 3px solid white;border-radius: 50%;box-shadow: 0 2px 8px rgba(0,0,0,0.3);"></div>
                        ${isHub ? `<div style="position: absolute;top: -8px; left: -8px;width: 40px; height: 40px;border-radius: 50%;background: ${color};opacity: 0.2;animation: pulse 2s infinite;"></div>` : ''}
                    </div>
                `,
                iconSize: [16, 16],
                iconAnchor: [8, 8],
            });

            const tooltipContent = `
                <div style="font-family: 'Poppins', sans-serif; text-align: center;">
                    <div style="display:flex; align-items:center; justify-content:center; gap:6px;">
                        ${resolveFlagHtml(route)}
                        <strong style="color:#0A2540; font-size:12px; white-space:nowrap;">${escapeHtml(route.name)}</strong>
                    </div>
                </div>
            `;

            const popupContent = `
                <div style="font-family: 'Poppins', sans-serif; min-width: 180px;">
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                        ${resolveFlagHtml(route)}
                        <strong style="color:#0A2540; font-size:14px;">${escapeHtml(route.name)}</strong>
                    </div>
                    <p style="color:#64748B; font-size:11px; margin:0 0 4px 0;">${escapeHtml(route.country)}</p>
                    ${route.description ? `<p style="color:#475569; font-size:11px; margin:6px 0;">${escapeHtml(route.description)}</p>` : ''}
                    ${route.transit_days ? `<p style="color:#EC2029; font-size:11px; font-weight:600; margin-top:6px;">⚓ Transit: ${escapeHtml(route.transit_days)} days</p>` : ''}
                </div>
            `;

            const marker = L.marker([route.latitude, route.mapLng], { icon })
                .bindTooltip(tooltipContent, {
                    permanent: true,
                    direction: isHub ? 'top' : 'right',
                    offset: isHub ? [0, -15] : [10, 0],
                    opacity: 1,
                    className: 'custom-tooltip'
                })
                .bindPopup(popupContent, {
                    closeButton: true,
                    maxWidth: 260,
                    autoPan: true
                })
                .addTo(markersLayer);

            markerRefs.push({ marker, category: route.category });
        } catch (e) {
            console.warn("Gagal menggambar marker untuk: " + route.name, e);
        }
    });

    if (validRoutes.length > 1) {
        try {
            const bounds = L.latLngBounds(validRoutes.map(r => [r.latitude, r.mapLng]));
            window.myRouteMap.fitBounds(bounds, { padding: [50, 50], maxZoom: 5 });
        } catch (e) {}
    }

    const filterButtons = document.querySelectorAll('.route-filter-btn');
    const infoTitle = document.getElementById('routeInfoTitle');
    const infoDesc = document.getElementById('routeInfoDesc');

    const ROUTE_INFO = {
        all: {
            title: 'Patimban Port Comprehensive Network',
            desc: `Displaying all ${validRoutes.length} active routes connecting Patimban Port to global and regional markets.`,
        },
        international: {
            title: 'International Shipping Routes',
            desc: 'Active international deep-sea lanes connecting Patimban to major global automotive hubs.',
        },
        domestic: {
            title: 'Domestic Feeder Network',
            desc: 'Connecting major domestic maritime trade pathways across Indonesia.',
        },
    };

    function setActiveRoute(category) {
        filterButtons.forEach(btn => {
            btn.classList.toggle('is-active', btn.dataset.route === category);
        });

        markerRefs.forEach(({ marker, category: cat }) => {
            if (category === 'all' || cat === category || cat === 'hub') {
                if (!markersLayer.hasLayer(marker)) markersLayer.addLayer(marker);
            } else {
                markersLayer.removeLayer(marker);
            }
        });

        lineRefs.forEach(({ line, category: cat }) => {
            if (category === 'all' || cat === category) {
                if (!linesLayer.hasLayer(line)) linesLayer.addLayer(line);
            } else {
                linesLayer.removeLayer(line);
            }
        });

        const info = ROUTE_INFO[category] || ROUTE_INFO.all;
        if (infoTitle) infoTitle.textContent = info.title;
        if (infoDesc) infoDesc.textContent = info.desc;
    }

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => setActiveRoute(btn.dataset.route));
    });

    setActiveRoute('all');
};

document.addEventListener('DOMContentLoaded', window.initHomeScripts);
document.addEventListener('swup:page:view', window.initHomeScripts);
</script>

<script>
/* ═══════════════════════════════════════════════════════════════
   SHOWCASE MODE — presentasi otomatis layar penuh
   Pemicu: tombol [data-showcase-open], ?showcase=1,
           atau otomatis saat browser masuk fullscreen (F11).
═══════════════════════════════════════════════════════════════ */
(function () {
    if (window.__pictShowcaseCleanup) window.__pictShowcaseCleanup();

    function initShowcase() {
        const root = document.getElementById('showcase');
        if (!root) return null;

        const listeners = [];
        const on = (target, type, fn, opts) => {
            target.addEventListener(type, fn, opts);
            listeners.push(() => target.removeEventListener(type, fn, opts));
        };

        /* ── Data rute (untuk slide peta) ── */
        const routes = (window.__pictRoutes || [])
            .map(r => ({ ...r, lat: parseFloat(r.latitude), lng: parseFloat(r.longitude) }))
            .filter(r => isFinite(r.lat) && isFinite(r.lng));

        let slides = [...root.querySelectorAll('.sc-slide')];
        const routeSlide = root.querySelector('[data-slide="routes"]');
        if (routeSlide && (typeof L === 'undefined' || routes.length < 2)) {
            routeSlide.remove();
            slides = slides.filter(s => s !== routeSlide);
        }

        const nonHub = routes.filter(r => r.category !== 'hub');
        const intlEl = root.querySelector('#scIntl');
        const domEl = root.querySelector('#scDom');
        if (intlEl) intlEl.dataset.count = nonHub.filter(r => r.category !== 'domestic').length;
        if (domEl) domEl.dataset.count = nonHub.filter(r => r.category === 'domestic').length;

        /* ── Elemen ── */
        const bar = root.querySelector('#scBar');
        const hint = root.querySelector('#scHint');
        const state = { open: false, autoOpened: false, dismissed: false, paused: false, index: 0, elapsed: 0, dur: 8000, last: 0, raf: 0, name: '' };

        /* ── Segmen progres ── */
        bar.innerHTML = '';
        const segs = slides.map((s, i) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'sc-seg';
            b.innerHTML = '<span class="sc-seg-fill"></span><span class="lbl"></span>';
            b.querySelector('.lbl').textContent = s.dataset.title || '';
            b.addEventListener('click', () => go(i));
            bar.appendChild(b);
            return b;
        });

        /* ── Hitung naik angka ── */
        function countUp(el) {
            const target = parseFloat(el.dataset.count);
            if (!isFinite(target)) return;
            const dec = parseInt(el.dataset.decimals || '0', 10);
            const dur = 1600;
            const t0 = performance.now();
            const step = now => {
                const p = Math.min((now - t0) / dur, 1);
                const e = 1 - Math.pow(1 - p, 3);
                el.textContent = (target * e).toLocaleString('en-US', { minimumFractionDigits: dec, maximumFractionDigits: dec });
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        }

        /* ── Galeri foto ── */
        const photos = [...root.querySelectorAll('.sc-photo')];
        const copy = root.querySelector('#scPhotoCopy');
        const pTitle = root.querySelector('#scPhotoTitle');
        const pDesc = root.querySelector('#scPhotoDesc');
        const pCount = root.querySelector('#scPhotoCount');
        let photoIdx = -1;
        function showPhoto(i) {
            if (i === photoIdx || !photos[i]) return;
            photoIdx = i;
            photos.forEach((p, k) => p.classList.toggle('is-on', k === i));
            pTitle.textContent = photos[i].dataset.title || '';
            pDesc.textContent = photos[i].dataset.desc || '';
            pCount.textContent = String(i + 1).padStart(2, '0') + ' / ' + String(photos.length).padStart(2, '0');
            copy.classList.remove('sc-swap'); void copy.offsetWidth; copy.classList.add('sc-swap');
        }

        /* ── Peta rute ── */
        let map = null, hubMarker = null, items = [], shown = 0, bounds = null;
        const rName = root.querySelector('#scRouteName');
        const rMeta = root.querySelector('#scRouteMeta');

        function pinIcon(color, size) {
            return L.divIcon({
                className: 'sc-pin',
                html: `<i style="width:${size}px;height:${size}px;background:${color}"></i>`,
                iconSize: [size, size],
                iconAnchor: [size / 2, size / 2],
            });
        }
        function colorOf(r) {
            return r.color || (r.category === 'hub' ? '#EC2029' : r.category === 'domestic' ? '#0EA5E9' : '#F59E0B');
        }
        function buildMap() {
            const el = root.querySelector('#scMap');
            if (!el || map) return;
            const hub = routes.find(r => r.category === 'hub');
            const refLng = hub ? hub.lng : 108;
            const pts = routes.map(r => ({ ...r, mLng: nearestLng(r.lng, refLng) }));

            map = L.map(el, {
                zoomControl: false, scrollWheelZoom: false, dragging: false, doubleClickZoom: false,
                touchZoom: false, keyboard: false, boxZoom: false, worldCopyJump: true, minZoom: 2,
            });
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
                attribution: 'Tiles © Esri', maxZoom: 16,
            }).addTo(map);

            bounds = L.latLngBounds(pts.map(r => [r.lat, r.mLng]));
            map.fitBounds(bounds, { padding: [60, 60], maxZoom: 5 });

            const hp = pts.find(r => r.category === 'hub');
            if (hp) {
                hubMarker = L.marker([hp.lat, hp.mLng], { icon: pinIcon('#EC2029', 22) })
                    .bindTooltip(escapeHtml(hp.name), { permanent: true, direction: 'top', offset: [0, -12], className: 'sc-tooltip' })
                    .addTo(map);
            }

            items = pts.filter(r => r.category !== 'hub').map(r => {
                const color = colorOf(r);
                const line = hp ? L.polyline([[hp.lat, hp.mLng], [r.lat, r.mLng]], { color, weight: 2, opacity: .85, className: 'sc-route-line' }) : null;
                const marker = L.marker([r.lat, r.mLng], { icon: pinIcon(color, 14) })
                    .bindTooltip(escapeHtml(r.name), { permanent: true, direction: 'right', offset: [8, 0], className: 'sc-tooltip' });
                return { route: r, line, marker };
            });
        }
        function announce(r) {
            if (rName) rName.textContent = r.name || '';
            if (rMeta) {
                const parts = [];
                if (r.country) parts.push(r.country);
                if (r.transit_days) parts.push('Transit ' + r.transit_days + ' days');
                rMeta.textContent = parts.join(' · ') || '\u00A0';
            }
        }
        function showRoutes(n) {
            if (!map) return;
            if (n < shown) {
                items.forEach(it => { if (it.line) it.line.remove(); it.marker.remove(); });
                shown = 0;
            }
            while (shown < n && items[shown]) {
                const it = items[shown];
                if (it.line) it.line.addTo(map);
                it.marker.addTo(map);
                announce(it.route);
                shown++;
            }
        }
        function enterRoutes() {
            buildMap();
            if (!map) return;
            showRoutes(0);
            if (rName) rName.textContent = 'Patimban Port';
            if (rMeta) rMeta.textContent = '\u00A0';
            const fit = () => { map.invalidateSize(); if (bounds) map.fitBounds(bounds, { padding: [60, 60], maxZoom: 5 }); };
            setTimeout(fit, 60);
            setTimeout(fit, 1100);
        }

        /* ── Navigasi slide ── */
        function go(i) {
            state.index = (i + slides.length) % slides.length;
            const slide = slides[state.index];
            state.elapsed = 0;
            state.dur = parseInt(slide.dataset.duration, 10) || 8000;
            state.name = slide.dataset.slide || '';

            slides.forEach((s, k) => s.classList.toggle('is-active', k === state.index));
            segs.forEach((g, k) => {
                g.classList.toggle('is-current', k === state.index);
                g.querySelector('.sc-seg-fill').style.transform = k < state.index ? 'scaleX(1)' : 'scaleX(0)';
            });

            slide.querySelectorAll('[data-count]').forEach(countUp);
            if (state.name === 'gallery') { photoIdx = -1; showPhoto(0); }
            if (state.name === 'routes') enterRoutes();
        }
        const next = () => go(state.index + 1);
        const prev = () => go(state.index - 1);

        /* ── Loop waktu (mendukung pause) ── */
        function loop(ts) {
            if (!state.open) return;
            if (!state.last) state.last = ts;
            const dt = Math.min(ts - state.last, 100);
            state.last = ts;

            if (!state.paused && !document.hidden) {
                state.elapsed += dt;
                const p = Math.min(state.elapsed / state.dur, 1);
                segs[state.index].querySelector('.sc-seg-fill').style.transform = `scaleX(${p})`;

                if (state.name === 'gallery' && photos.length) showPhoto(Math.min(photos.length - 1, Math.floor(p * photos.length)));
                if (state.name === 'routes' && items.length) showRoutes(Math.min(items.length, Math.ceil(Math.min(p / 0.78, 1) * items.length)));

                if (state.elapsed >= state.dur) next();
            }
            state.raf = requestAnimationFrame(loop);
        }

        /* ── Fullscreen ── */
        const fsEl = () => document.fullscreenElement || document.webkitFullscreenElement;
        const desktopLike = () => window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        function isFull() {
            if (fsEl()) return true;
            if (!desktopLike()) return false;
            return window.matchMedia('(display-mode: fullscreen)').matches ||
                   (window.innerWidth >= screen.width - 1 && window.innerHeight >= screen.height - 1);
        }
        function enterFS() {
            const f = root.requestFullscreen || root.webkitRequestFullscreen;
            if (f && !fsEl()) { try { const r = f.call(root); if (r && r.catch) r.catch(() => {}); } catch (e) {} }
        }
        function exitFS() {
            const f = document.exitFullscreen || document.webkitExitFullscreen;
            if (f && fsEl()) { try { const r = f.call(document); if (r && r.catch) r.catch(() => {}); } catch (e) {} }
        }

        /* ── Idle: sembunyikan kontrol & kursor ── */
        let idleT = 0;
        function poke() {
            root.classList.remove('is-idle');
            clearTimeout(idleT);
            idleT = setTimeout(() => root.classList.add('is-idle'), 3500);
        }

        /* ── Buka / tutup ── */
        function lazyLoad() {
            root.querySelectorAll('iframe[data-src]').forEach(f => { f.src = f.dataset.src; f.removeAttribute('data-src'); });
        }
        function open(opts = {}) {
            if (state.open) return;
            state.open = true;
            state.autoOpened = !!opts.auto;
            root.classList.add('is-open');
            root.setAttribute('aria-hidden', 'false');
            document.documentElement.style.overflow = 'hidden';
            lazyLoad();
            try { root.focus({ preventScroll: true }); } catch (e) {}
            go(0);
            state.last = 0;
            cancelAnimationFrame(state.raf);
            state.raf = requestAnimationFrame(loop);
            if (opts.fullscreen) enterFS();
            hint.classList.toggle('is-show', !opts.fullscreen && !isFull());
            poke();
        }
        function close(opts = {}) {
            if (!state.open) return;
            state.open = false;
            cancelAnimationFrame(state.raf);
            clearTimeout(idleT);
            root.classList.remove('is-open', 'is-idle');
            root.setAttribute('aria-hidden', 'true');
            document.documentElement.style.overflow = '';
            hint.classList.remove('is-show');
            const apiFull = !!fsEl();
            exitFS();
            if (!opts.silent) state.dismissed = !apiFull && isFull();
        }

        /* ── Deteksi fullscreen (F11 / API) ── */
        function checkFS() {
            const full = isFull();
            if (full && !state.open && !state.dismissed) open({ auto: true });
            else if (!full) {
                state.dismissed = false;
                if (state.open && state.autoOpened) close({ silent: true });
            }
        }

        /* ── Event ── */
        on(document, 'click', e => {
            const b = e.target.closest('[data-showcase-open]');
            if (b) { e.preventDefault(); open({ fullscreen: true }); }
        });

        on(root, 'click', e => {
            const b = e.target.closest('[data-sc]');
            if (!b) {
                if (hint.classList.contains('is-show')) { enterFS(); hint.classList.remove('is-show'); }
                return;
            }
            const a = b.dataset.sc;
            if (a === 'next') next();
            else if (a === 'prev') prev();
            else if (a === 'play') { state.paused = !state.paused; root.classList.toggle('is-paused', state.paused); }
            else if (a === 'fs') { fsEl() ? exitFS() : enterFS(); hint.classList.remove('is-show'); }
            else if (a === 'close') close();
        });

        on(document, 'keydown', e => {
            if (!state.open) return;
            poke();
            if (e.key === 'ArrowRight') next();
            else if (e.key === 'ArrowLeft') prev();
            else if (e.key === ' ') { e.preventDefault(); state.paused = !state.paused; root.classList.toggle('is-paused', state.paused); }
            else if (e.key === 'Escape') close();
            else if (e.key === 'f' || e.key === 'F') { fsEl() ? exitFS() : enterFS(); }
        });

        on(root, 'pointermove', poke);
        on(root, 'pointerdown', poke);

        let tx = null;
        on(root, 'touchstart', e => { tx = e.touches[0].clientX; }, { passive: true });
        on(root, 'touchend', e => {
            if (tx === null) return;
            const dx = e.changedTouches[0].clientX - tx;
            tx = null;
            if (Math.abs(dx) > 60) (dx < 0 ? next() : prev());
        });

        on(window, 'resize', () => { checkFS(); if (map && state.open) map.invalidateSize(); });
        on(document, 'fullscreenchange', checkFS);
        on(document, 'webkitfullscreenchange', checkFS);

        /* ── Auto-start ── */
        if (/[?&]showcase=1(&|$)/.test(location.search)) setTimeout(() => open({ auto: false }), 300);
        else setTimeout(checkFS, 400);

        return () => {
            listeners.forEach(fn => fn());
            cancelAnimationFrame(state.raf);
            clearTimeout(idleT);
            document.documentElement.style.overflow = '';
            if (map) { map.remove(); map = null; }
            if (state.open) { root.classList.remove('is-open'); exitFS(); }
        };
    }

    let teardown = null;
    const boot = () => { if (teardown) teardown(); teardown = initShowcase(); };

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot, { once: true });
    else boot();
    document.addEventListener('swup:page:view', boot);

    window.__pictShowcaseCleanup = () => {
        if (teardown) teardown();
        teardown = null;
        document.removeEventListener('swup:page:view', boot);
    };
})();
</script>
@endpush