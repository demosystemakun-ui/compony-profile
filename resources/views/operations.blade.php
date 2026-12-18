@extends('layouts.app')

@section('title', 'Operations — PT Patimban International Car Terminal')

@php
    $yardImages = [
        secure_asset('assets/images/patimban-yard-1.jpeg'),
        secure_asset('assets/images/car.jpeg'),
        secure_asset('assets/images/vessel-5.jpeg'),
        secure_asset('assets/images/car-4.jpeg'),
    ];
@endphp

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --color-navy:   #0A2540;
        --color-steel:  #1D4E74;
        --color-signal: #EC2029;
        --color-mist:   #eef5fb;
        --color-blush:  #fff1f1;
        --color-ink:    #16232E;
        --color-muted:  #5B6672;
        --color-line:   #dbe6f2;
    }

    body {
        font-family: 'Plus Jakarta Sans', 'Century Gothic', system-ui, sans-serif;
        background-color: var(--color-mist);
        color: var(--color-ink);
        -webkit-font-smoothing: antialiased;
    }
    h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Plus Jakarta Sans', 'Century Gothic', system-ui, sans-serif; }

    /* ═══ KUNCI LAYOUT ═══ */
    #swup, main, section {
        position: relative;
        width: 100%;
        max-width: 100vw;
    }
    .prevent-overflow { overflow: hidden !important; }

    .hide-scrollbar::-webkit-scrollbar { display: none; }
    .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    /* ═══ PEMISAH GELOMBANG ═══ */
    .divider { line-height: 0; width: 100%; overflow: hidden; margin-bottom: -1px; }
    .divider svg { display: block; width: 100%; height: 42px; margin-bottom: -2px; fill: currentColor; }
    @media (min-width: 640px) { .divider svg { height: 72px; } }
    .divider + section { position: relative; z-index: 1; }
    .wave.flip { transform: scaleX(-1); }

    /* Gelombang hero bergerak pelan */
    .wave-wrap { position: absolute; inset-inline: 0; bottom: -1px; line-height: 0; color: var(--color-mist); z-index: 5; pointer-events: none; overflow: hidden; }
    .wave-track { display: flex; width: 200%; }
    .wave-track svg { width: 50%; height: 56px; flex: none; }
    @media (min-width: 640px) { .wave-track svg { height: 100px; } }
    .wave-back  { position: absolute; inset-inline: 0; bottom: 0; opacity: .4; animation: drift 26s linear infinite; }
    .wave-front { position: relative; animation: drift 38s linear infinite reverse; }
    @keyframes drift { from { transform: translateX(0); } to { transform: translateX(-50%); } }

    /* Hero */
    .hero-in > * { animation: heroIn .9s cubic-bezier(.22,1,.36,1) both; }
    .hero-in > :nth-child(2) { animation-delay: .12s; }
    .hero-in > :nth-child(3) { animation-delay: .24s; }
    @keyframes heroIn { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }

    .squiggle {
        display: block; margin-top: .9rem; width: 84px; height: 10px;
        background: no-repeat center / contain url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 84 10'%3E%3Cpath d='M2 5 Q12 -1 21 5 T42 5 T63 5 T82 5' fill='none' stroke='%23ec2029' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E");
    }
    .squiggle.center { margin-inline: auto; }

    /* Hero slideshow */
    .hero-slide {
        position: absolute; inset: 0;
        background-size: cover; background-position: center;
        opacity: 0; transition: opacity 1.2s ease-in-out;
    }
    .hero-slide.active { opacity: 1; }

    /* Kartu angka */
    .stat-card {
        transition: transform .35s cubic-bezier(.22,1,.36,1), box-shadow .35s ease;
        box-shadow: 0 18px 40px -18px rgba(10,37,64,.3);
    }
    .stat-card:nth-child(1) { border-radius: 2.25rem 1rem 2.25rem 1rem;       background: #fff;               transform: rotate(-1.5deg); }
    .stat-card:nth-child(2) { border-radius: 1rem 2.25rem 1rem 2.25rem;       background: var(--color-blush); transform: translateY(10px) rotate(1deg); }
    .stat-card:nth-child(3) { border-radius: 2.25rem 2.25rem 1rem 2.25rem;    background: #fff;               transform: rotate(1.2deg); }
    .stat-card:nth-child(4) { border-radius: 1rem 2.25rem 2.25rem 2.25rem;    background: #e3eefb;            transform: translateY(10px) rotate(-1deg); }
    .stat-card:hover { transform: translateY(-6px) rotate(0deg); box-shadow: 0 26px 48px -18px rgba(10,37,64,.4); }

    /* Why PICT */
    .why-icon { transition: transform .4s cubic-bezier(.34,1.56,.64,1); }
    .why-item:hover .why-icon { transform: scale(1.08) rotate(-4deg); }
    .why-item:nth-child(1) .why-icon { border-radius: 2rem 2rem .6rem 2rem;   background: var(--color-blush); }
    .why-item:nth-child(2) .why-icon { border-radius: 2rem .6rem 2rem 2rem;   background: #e3eefb; }
    .why-item:nth-child(3) .why-icon { border-radius: .6rem 2rem 2rem 2rem;   background: #fff4e0; }
    @media (min-width: 768px) { .why-item:nth-child(2) { margin-top: 2.5rem; } }

    /* Wadah scroll horizontal */
    #news-gallery-slider {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    /* Layanan & kargo */
    .service-card.shape-a { border-radius: 2.75rem 1rem 2.75rem 1rem; }
    .service-card.shape-b { border-radius: 1rem 2.75rem 1rem 2.75rem; }
    @media (min-width: 768px) { .service-card.shape-b { margin-top: 2rem; } }

    .cargo-card {
        background: #fff;
        box-shadow: 0 16px 36px -22px rgba(10,37,64,.4);
        transition: transform .35s cubic-bezier(.22,1,.36,1), box-shadow .35s ease;
    }
    .cargo-card:nth-child(4n+1) { border-radius: 2rem 1rem 2rem 1rem; }
    .cargo-card:nth-child(4n+2) { border-radius: 1rem 2rem 1rem 2rem; }
    .cargo-card:nth-child(4n+3) { border-radius: 2rem 2rem 1rem 2rem; }
    .cargo-card:nth-child(4n)   { border-radius: 1rem 2rem 2rem 2rem; }
    @media (min-width: 1024px) { .cargo-card:nth-child(even) { transform: translateY(14px); } }
    .cargo-card:hover { transform: translateY(-6px); box-shadow: 0 26px 46px -22px rgba(10,37,64,.45); }

    /* Galeri */
    .gallery-card {
        box-shadow: 0 16px 36px -22px rgba(10,37,64,.45);
        transition: transform .35s cubic-bezier(.22,1,.36,1), box-shadow .35s ease;
    }
    .gallery-card:nth-child(odd)  { border-radius: 2rem 2rem .75rem 2rem; }
    .gallery-card:nth-child(even) { border-radius: 2rem .75rem 2rem 2rem; }
    .gallery-card:hover { transform: translateY(-6px); box-shadow: 0 26px 46px -22px rgba(10,37,64,.5); }

    /* Tombol */
    .btn-soft { transition: transform .3s cubic-bezier(.34,1.56,.64,1), background-color .2s ease, border-color .2s ease; }
    .btn-soft:hover { transform: translateY(-3px) scale(1.03); }

    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-track { background: var(--color-mist); }
    ::-webkit-scrollbar-thumb { background: #b8c9dc; border-radius: 9999px; }
    ::-webkit-scrollbar-thumb:hover { background: #93abc6; }

    /* ═══ IKON LEBIH HIDUP ═══ */
    @keyframes blob {
        0%,100% { border-radius: 42% 58% 55% 45% / 50% 45% 55% 50%; }
        50%     { border-radius: 58% 42% 45% 55% / 45% 55% 45% 55%; }
    }
    @keyframes floaty { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }

    /* Why PICT: bentuk blob bernapas + ikon melayang pelan */
    .why-icon { animation: blob 11s ease-in-out infinite; }
    .why-item:nth-child(2) .why-icon { animation-delay: -3.5s; }
    .why-item:nth-child(3) .why-icon { animation-delay: -7s; }
    .why-icon img { animation: floaty 5s ease-in-out infinite; }
    .why-item:nth-child(2) .why-icon img { animation-delay: -1.7s; }
    .why-item:nth-child(3) .why-icon img { animation-delay: -3.3s; }

    /* Kartu kargo: ikon sedikit "mengangguk" saat hover */
    .cargo-card img { transition: transform .5s cubic-bezier(.34,1.56,.64,1); }
    .cargo-card:hover img { transform: rotate(-6deg) scale(1.1); }

    @media (prefers-reduced-motion: reduce) {
        .hero-in > *, .wave-back, .wave-front { animation: none !important; }
        .why-icon, .why-icon img { animation: none !important; }
        .stat-card, .why-icon, .cargo-card, .gallery-card, .btn-soft { transition: none !important; }
    }
</style>
@endpush

@section('content')

{{-- 1. HERO --}}
<section class="relative min-h-[75vh] sm:min-h-[88vh] w-full flex flex-col justify-between bg-slate-900 pt-28 pb-0 prevent-overflow">
    <div id="hero-slideshow" class="absolute inset-0 z-0">
        @foreach([
            secure_asset('assets/images/vessel-1.jpeg'),
            secure_asset('assets/images/patimban-yard-2.jpeg'),
            secure_asset('assets/images/vessel-5.jpeg'),
            secure_asset('assets/images/car-4.jpeg'),
        ] as $index => $img)
            <div class="hero-slide {{ $index === 0 ? 'active' : '' }}" style="background-image: url('{{ $img }}');"></div>
        @endforeach
    </div>

    <div class="absolute inset-0 bg-gradient-to-b from-slate-950/75 via-slate-950/45 to-slate-950/85 z-[1] pointer-events-none"></div>

    <div class="hero-in relative max-w-7xl mx-auto px-5 sm:px-6 z-10 w-full my-auto pt-8 pb-32 sm:pb-48">
        <h1 class="max-w-3xl text-3xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-[1.1] mb-4 sm:mb-6">
            A Ro-Ro terminal built to move vehicles, not just words.
        </h1>
        <p class="text-sm sm:text-lg text-slate-200 leading-relaxed max-w-2xl">
            From vessel arrival to gate-out, every unit that crosses our berth is tracked, inspected, and handled to a zero-scratch standard.
        </p>

        @php
            $credentials = ['Smart Terminal', 'ISO Standards', 'Real-Time Monitoring'];
        @endphp
        <div class="mt-8 flex flex-wrap gap-2.5">
            @foreach($credentials as $cred)
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-2 text-xs sm:text-sm font-semibold text-white ring-1 ring-white/25 backdrop-blur">
                    <svg viewBox="0 0 16 16" class="w-3.5 h-3.5 text-white/80 flex-shrink-0" aria-hidden="true">
                        <path d="M2 8.5L6 12L14 3" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    {{ $cred }}
                </span>
            @endforeach
        </div>
    </div>

    <div class="wave-wrap" aria-hidden="true">
        <div class="wave-track wave-back">
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none"><path fill="currentColor" d="M0 70 Q360 10 720 70 T1440 70 V120 H0Z"/></svg>
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none"><path fill="currentColor" d="M0 70 Q360 10 720 70 T1440 70 V120 H0Z"/></svg>
        </div>
        <div class="wave-track wave-front">
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none"><path fill="currentColor" d="M0 80 Q360 20 720 80 T1440 80 V120 H0Z"/></svg>
            <svg viewBox="0 0 1440 120" preserveAspectRatio="none"><path fill="currentColor" d="M0 80 Q360 20 720 80 T1440 80 V120 H0Z"/></svg>
        </div>
    </div>
</section>

{{-- 2. TERMINAL AT A GLANCE --}}
<section class="relative z-20 bg-[#eef5fb] px-5 sm:px-6 pb-14 pt-0">
    @php
        $glanceStats = [
            ['value' => '218', 'label' => 'Thousand units, annual capacity', 'color' => 'navy',   'counter' => true],
            ['value' => '300', 'label' => 'Metres of Ro-Ro berth',            'color' => 'navy',   'counter' => true],
            ['value' => '24/7','label' => 'Continuous operations',            'color' => 'navy',   'counter' => false],
        ];
    @endphp

    <div class="max-w-7xl mx-auto -mt-16 sm:-mt-32 grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6">
        @foreach($glanceStats as $s)
            <div class="stat-card p-5 sm:p-7">
                <div class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-1
                            {{ $s['color'] === 'signal' ? 'text-[#EC2029]' : 'text-[#0A2540]' }}
                            {{ $s['counter'] ? 'counter' : '' }}"
                     @if($s['counter']) data-target="{{ $s['value'] }}" @endif>
                    {{ $s['counter'] ? '0' : $s['value'] }}
                </div>
                <div class="text-xs sm:text-sm text-[var(--color-muted)]">{{ $s['label'] }}</div>
            </div>
        @endforeach
    </div>
</section>

<div class="divider bg-[#eef5fb] text-white" aria-hidden="true">
    <svg viewBox="0 0 1440 80" preserveAspectRatio="none"><path d="M0 40 Q360 -10 720 40 T1440 40 V80 H0Z"/></svg>
</div>

{{-- 3. WHY PICT --}}
<section class="pt-6 pb-14 sm:pb-20 bg-white relative">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 relative z-10">
        <div class="max-w-2xl mb-10 sm:mb-14">
            <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0A2540] tracking-tight leading-tight">
                Three things a shipping line checks before choosing a terminal
            </h2>
            <span class="squiggle" aria-hidden="true"></span>
            <p class="mt-4 text-[var(--color-muted)] text-sm sm:text-base leading-relaxed">
                Digital visibility, certified safety, and a location that shortens the distance between the factory and the ship.
            </p>
        </div>

        @php
            $whyPict = [
                ['img' => 'smart-icon.png', 'alt' => 'Smart Terminal', 'title' => 'Smart terminal technology', 'desc' => 'A Terminal Management System, automated gate controls, and RFID tracking give operators instant visibility of every vessel and yard position.'],
                ['img' => 'internet-icon.png', 'alt' => 'International Safety', 'title' => 'International safety standard', 'desc' => 'We hold to the ISPS Code and relevant ISO certifications, with safety protocols that protect personnel and cargo on every shift.'],
                ['img' => 'ekskapator-icon.png', 'alt' => 'Efficient Logistics', 'title' => 'Efficient automotive logistics', 'desc' => 'Positioned on the north coast of West Java, close to manufacturing hubs and on direct international shipping routes, cutting turnaround time.'],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-12">
            @foreach($whyPict as $item)
                <div class="why-item text-center">
                    <div class="why-icon w-24 h-24 mb-6 mx-auto flex items-center justify-center p-5 relative z-10">
                        <img src="{{ secure_asset('assets/images/' . $item['img']) }}" alt="{{ $item['alt'] }}" class="w-full h-full object-contain">
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-[#0A2540] mb-2">{{ $item['title'] }}</h3>
                    <p class="text-[var(--color-muted)] text-sm leading-relaxed">{{ $item['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. SERVICES --}}
<section class="pt-6 pb-16 sm:pb-24 bg-white relative">
    <div class="max-w-7xl mx-auto px-5 sm:px-6">
        <div class="max-w-2xl mb-10 sm:mb-14">
            <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0A2540] tracking-tight leading-tight">
                Two capabilities, one terminal
            </h2>
            <span class="squiggle" aria-hidden="true"></span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
            <div class="service-card shape-a group relative h-80 sm:h-[400px] overflow-hidden bg-slate-900 shadow-[0_24px_50px_-26px_rgba(10,37,64,.6)]">
                <div class="absolute inset-0 bg-cover bg-center transform group-hover:scale-105 transition-transform duration-700" style="background-image: url('{{ secure_asset('assets/images/background.jpeg') }}')"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/35 to-transparent"></div>
                <div class="absolute inset-0 p-7 sm:p-9 flex flex-col justify-end">
                    <span class="mb-3 inline-block w-fit rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-white ring-1 ring-white/25 backdrop-blur">Maritime solutions</span>
                    <h3 class="text-xl sm:text-2xl font-bold text-white mb-2">Ro-Ro vessel handling</h3>
                    <p class="text-slate-200 text-sm max-w-md">Deep-water berth facilities and experienced mooring teams for a fast, safe vessel turnaround.</p>
                </div>
            </div>

            <div class="service-card shape-b group relative h-80 sm:h-[400px] overflow-hidden bg-slate-900 shadow-[0_24px_50px_-26px_rgba(10,37,64,.6)]">
                <div class="absolute inset-0 bg-cover bg-center transform group-hover:scale-105 transition-transform duration-700" id="yard-slideshow" style="background-image: url('{{ $yardImages[0] }}');"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/35 to-transparent"></div>
                <div class="absolute inset-0 p-7 sm:p-9 flex flex-col justify-end">
                    <span class="mb-3 inline-block w-fit rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-white ring-1 ring-white/25 backdrop-blur">Storage facility</span>
                    <h3 class="text-xl sm:text-2xl font-bold text-white mb-2">Advanced yard management</h3>
                    <p class="text-slate-200 text-sm max-w-md">High-capacity staging yards with automated tracking, surveillance, and weather protection.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="divider bg-white text-[#eef5fb]" aria-hidden="true">
    <svg viewBox="0 0 1440 80" preserveAspectRatio="none"><path d="M0 50 Q360 0 720 50 T1440 50 V80 H0Z"/></svg>
</div>

{{-- 5. VEHICLE CARGO TYPES --}}
<section class="pt-6 pb-20 sm:pb-28 bg-[#eef5fb] relative">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 relative">
        <div class="max-w-2xl mb-10 sm:mb-14">
            <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0A2540] tracking-tight leading-tight">
                Handling protocols by vehicle class
            </h2>
            <span class="squiggle" aria-hidden="true"></span>
        </div>

        @php
            $cargoTypes = [
                ['img' => 'vehicle.png', 'alt' => 'Passenger Vehicle', 'title' => 'Passenger vehicle', 'desc' => 'Sedans, SUVs, MPVs, and electric vehicles handled under scratch-free procedures.', 'tag' => 'Light vehicle', 'tagClass' => 'bg-red-50 text-[#b91c1c]'],
                ['img' => 'bus-truck.png', 'alt' => 'Bus & Truck', 'title' => 'Bus & truck', 'desc' => 'Heavy logistics trucks, industrial chassis, and transport vehicles with reinforced ramp pathways.', 'tag' => 'Commercial', 'tagClass' => 'bg-sky-50 text-[#1D4E74]'],
                ['img' => 'ekskapator.png', 'alt' => 'Heavy Equipment', 'title' => 'Heavy equipment', 'desc' => 'Excavators, wheel loaders, and bulldozers destined for mining and agricultural projects.', 'tag' => 'Project cargo', 'tagClass' => 'bg-red-50 text-[#b91c1c]'],
                ['img' => 'cargo.png', 'alt' => 'General Cargo', 'title' => 'General cargo', 'desc' => 'Static cargo and non-vehicle shipments managed under standard warehousing procedures.', 'tag' => 'General cargo', 'tagClass' => 'bg-sky-50 text-[#1D4E74]'],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
            @foreach($cargoTypes as $item)
                <div class="cargo-card p-6 sm:p-8">
                    <div class="w-16 h-16 mb-5 flex items-center justify-center">
                        <img src="{{ secure_asset('assets/images/' . $item['img']) }}" alt="{{ $item['alt'] }}" class="w-full h-full object-contain">
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-[#0A2540] mb-1.5">{{ $item['title'] }}</h3>
                    <p class="text-[var(--color-muted)] text-sm leading-relaxed mb-4">{{ $item['desc'] }}</p>
                    <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $item['tagClass'] }}">{{ $item['tag'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<div class="divider bg-[#eef5fb] text-white" aria-hidden="true">
    <svg viewBox="0 0 1440 80" preserveAspectRatio="none" class="wave flip"><path d="M0 40 Q360 90 720 40 T1440 40 V80 H0Z"/></svg>
</div>

{{-- 6. GALLERY --}}
<section id="gallery" class="pt-6 pb-14 sm:pb-20 bg-white relative">
    <div class="max-w-7xl mx-auto px-5 sm:px-6">
        <div class="mb-8">
            <h2 class="text-2xl sm:text-4xl font-extrabold text-[#0A2540] tracking-tight">
                Inside the terminal
            </h2>
            <span class="squiggle" aria-hidden="true"></span>
        </div>

        <div id="news-gallery-slider" class="flex items-stretch gap-4 sm:gap-6 overflow-x-auto px-1 pb-8 pt-3 snap-x hide-scrollbar w-full max-w-full">
            @forelse($galleries as $index => $item)
                <div class="gallery-card group relative bg-white ring-1 ring-slate-100 overflow-hidden min-w-[300px] sm:min-w-[360px] max-w-[360px] flex-shrink-0 snap-start flex flex-col cursor-pointer" onclick="pauseAutoSlideAndFocus({{ $index }})">
                    <div class="relative h-48 sm:h-56 overflow-hidden bg-slate-900">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        <span class="absolute left-3 top-3 rounded-full bg-[#EC2029] px-3 py-1 text-xs font-semibold text-white shadow">{{ $item->tag }}</span>
                    </div>
                    <div class="p-5 flex flex-col justify-between flex-grow">
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-[#0A2540] mb-2 group-hover:text-[#EC2029] transition-colors line-clamp-1">{{ $item->title }}</h3>
                            <p class="text-[var(--color-muted)] text-sm leading-relaxed line-clamp-2 mb-4">{{ $item->description }}</p>
                        </div>
                        <div class="space-y-2 pt-3 text-xs text-[var(--color-muted)]">
                            <div class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-[#EC2029] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="font-medium text-slate-700">{{ $item->date_info }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-[#1D4E74] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span class="truncate">{{ $item->location }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="w-full text-center py-10 text-slate-400">No galleries available yet.</div>
            @endforelse
        </div>
    </div>
</section>

<div class="divider bg-white text-[#0A2540]" aria-hidden="true">
    <svg viewBox="0 0 1440 80" preserveAspectRatio="none"><path d="M0 50 Q360 0 720 50 T1440 50 V80 H0Z"/></svg>
</div>

@endsection

@push('scripts')
<script>
(function () {
    const YARD_IMAGES = @json($yardImages);

    const safe = (name, fn) => { try { fn(); } catch (e) { console.error('[operations] ' + name + ' gagal:', e); } };

    /* ─── 1. Galeri auto-slide ─── */
    let isAutoSlideActive = true;
    let resumeTimeout = null;

    function pauseAutoSlide() {
        isAutoSlideActive = false;
        clearTimeout(resumeTimeout);
        resumeTimeout = setTimeout(() => { isAutoSlideActive = true; }, 7000);
    }
    window.pauseAutoSlideAndFocus = pauseAutoSlide;

    function initGallery() {
        const slider = document.getElementById('news-gallery-slider');
        if (!slider || slider.dataset.bound === '1') return;
        slider.dataset.bound = '1';

        setInterval(() => {
            if (!isAutoSlideActive) return;
            const card = slider.querySelector('.gallery-card');
            if (!card) return;
            const cardWidth = card.offsetWidth + 24;
            const maxScrollLeft = slider.scrollWidth - slider.clientWidth;
            let next = slider.scrollLeft + cardWidth;
            if (next > maxScrollLeft + 5) next = 0;
            slider.scrollTo({ left: next, behavior: 'smooth' });
        }, 3500);

        ['mousedown', 'touchstart'].forEach(type => slider.addEventListener(type, pauseAutoSlide, { passive: true }));
    }

    /* ─── 2. Slideshow hero & yard ─── */
    function initSlideshows() {
        const hero = document.getElementById('hero-slideshow');
        if (hero && hero.dataset.bound !== '1') {
            hero.dataset.bound = '1';
            const slides = hero.querySelectorAll('.hero-slide');
            let i = 0;
            if (slides.length > 1) {
                setInterval(() => {
                    slides[i].classList.remove('active');
                    i = (i + 1) % slides.length;
                    slides[i].classList.add('active');
                }, 5000);
            }
        }

        const yard = document.getElementById('yard-slideshow');
        if (yard && yard.dataset.bound !== '1' && YARD_IMAGES.length > 1) {
            yard.dataset.bound = '1';
            let j = 0;
            setInterval(() => {
                j = (j + 1) % YARD_IMAGES.length;
                yard.style.backgroundImage = "url('" + YARD_IMAGES[j] + "')";
            }, 4000);
        }
    }

    /* ─── 3. Counter angka ─── */
    function initCounters() {
        document.querySelectorAll('.counter').forEach(counter => {
            if (counter.dataset.bound === '1') return;
            counter.dataset.bound = '1';

            const target = +counter.getAttribute('data-target');
            const step = () => {
                const count = +counter.innerText.replace(/,/g, '');
                if (count < target) {
                    counter.innerText = Math.min(target, Math.ceil(count + target / 200)).toLocaleString();
                    setTimeout(step, 15);
                } else {
                    counter.innerText = target.toLocaleString();
                }
            };
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) { step(); obs.unobserve(entry.target); }
                });
            }, { threshold: 0.5 });
            observer.observe(counter);
        });
    }

    function boot() {
        safe('gallery', initGallery);
        safe('slideshows', initSlideshows);
        safe('counters', initCounters);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
</script>
@endpush