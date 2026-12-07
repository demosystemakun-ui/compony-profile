@extends('layouts.app')

@section('title', 'Our Services — PT Patimban International Car Terminal')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
<style>
    /* ═══ DESIGN SYSTEM — PICT PREMIUM LIGHT LUXURY ═══ */
    :root {
        --color-navy:      #071E3D;
        --color-ocean:     #0F4C81;
        --color-steel:     #2563EB;
        --color-signal:    #D62828;
        --color-paper:     #F8FAFC;
        --color-ink:       #0F172A;
        --color-muted:     #64748B;
        --color-line:      #E2E8F0;
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--color-paper);
        color: var(--color-ink);
        overflow-x: hidden;
    }

    h1, h2, h3, h4, h5, h6, .font-heading {
        font-family: 'Manrope', sans-serif;
    }

    /* ═══ EYEBROW LABEL — konsisten di semua section ═══ */
    .eyebrow {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
    }
    .eyebrow.steel  { color: var(--color-steel); }
    .eyebrow.signal { color: var(--color-signal); }

    /* ═══ GLASS CARD ═══ */
    .glass-card {
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(226, 232, 240, 0.85);
        box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.05);
    }

    /* ═══ SCROLLBAR ═══ */
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: var(--color-paper); }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>
@endpush

@section('content')

{{-- ═══════════════════════════════════════════════════════════════
1. HERO SECTION
═══════════════════════════════════════════════════════════════ --}}
<section class="relative min-h-[72vh] sm:min-h-[78vh] w-full flex flex-col justify-between overflow-hidden bg-slate-900 pt-28 sm:pt-32 pb-16 sm:pb-20">
    <div class="absolute inset-0 bg-cover bg-center transform scale-105 opacity-45"
         style="background-image: url('{{ secure_asset("assets/images/patimban-yard-3.jpeg") }}');"
         data-aos="zoom-out" data-aos-duration="1500"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/70 to-slate-950/40"></div>
    <div class="pointer-events-none absolute -top-32 -right-32 h-96 w-96 rounded-full bg-[#2563EB]/15 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-6 z-10 w-full my-auto">
        <div class="max-w-4xl">
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold text-white tracking-tight font-heading leading-[1.03] mb-6"
                data-aos="fade-up" data-aos-delay="200">
                Enterprise Port<br class="hidden sm:block">
                <span class="text-[#D62828]">Portfolio</span>
            </h1>

            <p class="text-base sm:text-xl lg:text-2xl text-slate-200 font-light leading-relaxed max-w-3xl"
               data-aos="fade-up" data-aos-delay="350">
                Specialized marine, stevedoring, and multi-modal logistics solutions engineered for global automotive manufacturers.
            </p>
        </div>
    </div>

   {{-- Credential strip --}}
<div class="relative max-w-7xl mx-auto px-6 w-full z-10 pt-8 border-t border-white/10 mt-12"
     data-aos="fade-up" data-aos-delay="500">
    @php
        $credentials = [
            [
                'title' => 'Tariff Transparency',
                'desc'  => 'Published rates, no hidden surcharges',
                'icon'  => '<path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>',
            ],
            [
                'title' => 'Dedicated Account Team',
                'desc'  => 'One point of contact per manufacturer',
                'icon'  => '<path d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>',
            ],
            [
                'title' => 'Custom SLA Guarantee',
                'desc'  => 'Turnaround commitments in writing',
                'icon'  => '<path d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>',
            ],
            [
                'title' => '24/7 Commercial Desk',
                'desc'  => 'Berth and cargo queries, any hour',
                'icon'  => '<path d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>',
            ],
        ];
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-7 lg:gap-x-0 lg:divide-x lg:divide-white/10">
        @foreach($credentials as $c)
            <div class="flex items-start gap-3 lg:px-8 lg:first:pl-0 lg:last:pr-0">
                <svg class="w-5 h-5 text-slate-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    {!! $c['icon'] !!}
                </svg>
                <div>
                    <div class="text-sm font-semibold text-white leading-snug">{{ $c['title'] }}</div>
                    <div class="text-xs text-slate-400 mt-1 leading-relaxed">{{ $c['desc'] }}</div>
                </div>
            </div>
        @endforeach
    </div>
</div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
2. COMMERCIAL TARIFF HIGHLIGHTS (floating card)
═══════════════════════════════════════════════════════════════ --}}
<section class="relative z-20 max-w-7xl mx-auto px-6 -mt-6 sm:-mt-12 mb-20 sm:mb-28" data-aos="fade-up">
    @php
        $tariffs = [
            ['label' => 'Berthage Rate',       'value' => 'Competitive',  'desc' => 'Based on GT per 24 hours block',        'accent' => 'steel'],
            ['label' => 'Staging Yard Tariff', 'value' => 'Tiered Slabs', 'desc' => 'Optimized for volume manufacturers',    'accent' => 'steel'],
            ['label' => 'Handling SLA',        'value' => '< 2 Minutes',  'desc' => 'Average unit discharge turnaround',     'accent' => 'signal'],
        ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
        @foreach($tariffs as $t)
            @php
                $isRed       = $t['accent'] === 'signal';
                $borderHover = $isRed ? 'hover:border-red-400' : 'hover:border-blue-400';
            @endphp
            <div class="glass-card rounded-3xl p-7 sm:p-8 text-center flex flex-col justify-between h-full transition-all duration-500 shadow-xl {{ $borderHover }}">
                <div class="eyebrow {{ $isRed ? 'signal' : 'steel' }} mb-3">{{ $t['label'] }}</div>
                <div class="text-2xl sm:text-3xl font-extrabold text-[#071E3D] font-heading tracking-tight mb-2">
                    {!! $t['value'] === '< 2 Minutes' ? '&lt; 2 Minutes' : $t['value'] !!}
                </div>
                <div class="text-xs sm:text-sm text-slate-500">{{ $t['desc'] }}</div>
            </div>
        @endforeach
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
3. CORE SERVICE MATRIX (DATA DARI DATABASE)
═══════════════════════════════════════════════════════════════ --}}
<section id="commercial-matrix" class="max-w-7xl mx-auto px-6 py-12 sm:py-16 bg-white text-slate-800" data-aos="fade-up">
    <div class="text-center mb-12 sm:mb-16">
        <span class="eyebrow signal block mb-2">Commercial Portfolio</span>
        <h2 class="text-3xl sm:text-5xl font-extrabold text-[#071E3D] tracking-tight font-heading">
            Core Service Matrix
        </h2>
        <p class="text-slate-600 max-w-2xl mx-auto mt-4 text-sm sm:text-base leading-relaxed">
            Detailed breakdown of our operational divisions designed to accommodate diverse automotive manufacturing needs.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-stretch">
        @forelse($portfolio as $index => $item)
            <div class="bg-slate-50 rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col h-full group"
                 data-aos="fade-up" data-aos-delay="{{ min(($index + 1) * 100, 300) }}">
                <div class="relative h-52 sm:h-56 overflow-hidden shrink-0">
                    <img src="{{ $item->image_url }}"
                         alt="{{ $item->title }}"
                         class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-950/20 to-transparent"></div>
                    <div class="absolute bottom-4 left-6 right-6 text-white font-bold text-lg font-heading leading-snug">
                        {{ $item->title }}
                    </div>
                </div>
                <div class="p-6 sm:p-8 flex-grow flex flex-col">
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed mb-6">
                        {{ $item->description }}
                    </p>
                    {{-- Items (dari kolom location di DB) --}}
                    @if($item->location)
                        <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium mt-auto pt-2 border-t border-slate-200/70">
                            @foreach(explode('|', $item->location) as $feat)
                                @if(trim($feat))
                                    <li class="flex items-start gap-2.5">
                                        <span class="text-[#D62828] font-bold leading-none mt-1 shrink-0">•</span>
                                        <span class="leading-relaxed">{{ trim($feat) }}</span>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 text-slate-400 text-sm">
                No portfolio data available. 
            </div>
        @endforelse
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
4. VALUE-ADDED SERVICE ADD-ONS (DATA DARI DATABASE)
═══════════════════════════════════════════════════════════════ --}}
<section class="py-20 sm:py-24 bg-[#F8FAFC] relative overflow-hidden border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center max-w-3xl mx-auto mb-14 sm:mb-20" data-aos="fade-up">
            <span class="eyebrow steel block mb-3">Customized Packages</span>
            <h2 class="text-3xl sm:text-5xl font-extrabold text-[#071E3D] tracking-tight font-heading">
                Value-Added Solutions
            </h2>
            <p class="mt-4 text-slate-600 text-sm sm:text-base leading-relaxed">
                Enhance your supply chain with specialized pre-delivery inspections.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">
            @forelse($addOns as $index => $addon)
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col sm:flex-row items-stretch h-full"
                     data-aos="fade-up" data-aos-delay="{{ min(($index + 1) * 100, 300) }}">
                    <div class="w-full sm:w-5/12 h-52 sm:h-auto min-h-[12rem] relative shrink-0 overflow-hidden">
                        <img src="{{ $addon->image_url }}"
                             alt="{{ $addon->title }}"
                             class="absolute inset-0 w-full h-full object-cover">
                    </div>
                    <div class="w-full sm:w-7/12 p-6 sm:p-8 flex flex-col justify-center">
                        <h3 class="text-xl font-bold text-[#071E3D] mb-2.5 font-heading leading-snug">
                            {{ $addon->title }}
                        </h3>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            {{ $addon->description }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-slate-400 text-sm">
                    No value-added solutions available.
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
5. CALL TO ACTION
═══════════════════════════════════════════════════════════════ --}}
<section class="py-20 sm:py-24 relative overflow-hidden bg-cover bg-center"
         style="background-image: url('{{ secure_asset("assets/images/background.jpeg") }}')">
    <div class="absolute inset-0 bg-[#071E3D]/90"></div>
    <div class="pointer-events-none absolute -top-32 -right-32 h-96 w-96 rounded-full bg-[#D62828]/15 blur-3xl"></div>

    <div class="max-w-5xl mx-auto px-6 text-center relative z-10" data-aos="fade-up">
        <span class="eyebrow block mb-4" style="color: rgba(255,255,255,0.6);">Get in touch</span>
        <h2 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight font-heading mb-6 leading-tight">
            Ready to Move Your Automotive Logistics to the Next Level?
        </h2>
        <p class="text-slate-300 text-base sm:text-lg max-w-2xl mx-auto mb-10 leading-relaxed">
            Connect with our commercial and operations team to discuss berth reservation, cargo handling, and long-term partnership opportunities.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4">
            <a href="{{ url('/contact') }}"
               class="group inline-flex items-center gap-2 px-8 py-4 rounded-full bg-[#D62828] text-white font-semibold tracking-wide text-sm hover:bg-red-700 transition-all shadow-lg shadow-red-600/30">
                Contact Commercial Team
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
            <a href="{{ url('/our-tariffs') }}"
               class="px-8 py-4 rounded-full bg-white/10 backdrop-blur-md text-white font-semibold tracking-wide text-sm hover:bg-white/20 transition-all border border-white/25">
                View Tariff Structure
            </a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
(function () {
    function initServicesAos() {
        if (typeof AOS === 'undefined') return;
        AOS.init({
            duration: 900,
            easing: 'ease-out-cubic',
            once: true,
            offset: 100
        });
        AOS.refresh();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initServicesAos);
    } else {
        initServicesAos();
    }
})();
</script>
@endpush