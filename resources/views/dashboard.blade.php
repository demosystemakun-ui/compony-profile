@php
    $focus     = 'focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0A2540]';
    $btn       = "inline-flex items-center justify-center rounded-full bg-[#eef5fb] px-3.5 py-1.5 text-xs font-semibold text-[#0A2540] transition hover:bg-[#dce8f5] $focus";
    $card      = 'bg-white rounded-2xl shadow-sm border border-slate-100';
    $cardHead  = 'flex items-center justify-between gap-4 px-5 pt-5 pb-3';
    $pillGray  = 'inline-block rounded-full bg-[#eef5fb] px-2.5 py-0.5 text-xs font-semibold text-[#0A2540]';

    $firstName = \Illuminate\Support\Str::before(auth()->user()->name ?? 'there', ' ');
    $staleTotal = $staleNews + $staleTariffs;

    $stats = [
        ['label' => 'News',            'value' => $totalNews,          'sub' => 'Updated ' . $lastNewsAgo,             'href' => route('admin.news.index')],
        ['label' => 'Tariffs',         'value' => $totalTariffs,       'sub' => 'Updated ' . $lastTariffAgo,           'href' => route('admin.tariffs.index')],
        ['label' => 'Gallery',         'value' => $totalGallery ?? 0,  'sub' => 'Updated ' . ($lastGalleryAgo ?? '-'), 'href' => url('/pict-internal-admin-portal/gallery')],
        ['label' => 'Shipping routes', 'value' => $totalRoutes ?? 0,   'sub' => ($activeRoutes ?? 0) . ' active',      'href' => url('/pict-internal-admin-portal/shipping-routes')],
        ['label' => 'Visitors today',  'value' => number_format($todayVisits ?? 0), 'sub' => number_format($todayUniqueIps ?? 0) . ' unique IPs', 'href' => '#'],
    ];
    if ($isSuperAdmin) {
        $stats[] = ['label' => 'Users', 'value' => $totalUsers, 'sub' => 'Registered in the system', 'href' => route('users.index')];
    }
@endphp

<x-admin-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-[#0A2540] leading-tight tracking-tight">
                {{ __('Dashboard - Manage Content') }}
            </h2>
            <p class="text-xs text-slate-500">Summary of activities and published content for PICT</p>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto space-y-6">

        @if(session('success'))
            <div role="status" class="flex items-start gap-3 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-900 ring-1 ring-emerald-200">
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        {{-- BANNER --}}
        <section class="relative overflow-hidden rounded-2xl bg-[#0A2540] px-5 py-6 sm:px-8 sm:py-7 text-white">
            <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Hello, {{ $firstName }}</h3>
            <p class="mt-1 text-sm text-slate-300">Here is where your content stands today.</p>

            @if($staleTotal > 0)
                <p class="mt-3 inline-flex w-fit max-w-full items-start gap-2 rounded-lg bg-amber-400/15 px-3 py-2 text-sm text-amber-100 ring-1 ring-amber-300/30">
                    <span><strong class="font-bold">{{ $staleTotal }} items need an update.</strong> {{ $staleNews }} news and {{ $staleTariffs }} tariffs untouched for over 30 days.</span>
                </p>
            @else
                <p class="mt-3 inline-flex w-fit items-center gap-2 rounded-full bg-emerald-400/15 px-3 py-1.5 text-sm text-emerald-100 ring-1 ring-emerald-300/30">
                    <span class="h-2 w-2 rounded-full bg-emerald-400" aria-hidden="true"></span>
                    All content is up to date
                </p>
            @endif

            <div class="mt-4 flex flex-wrap gap-2">
                <a href="{{ route('news.create') }}"
                   class="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-1.5 text-sm font-bold text-[#0A2540] transition hover:bg-red-50 {{ $focus }}">
                    Add news
                </a>
                <a href="{{ route('admin.tariffs.create') }}"
                   class="inline-flex items-center rounded-full bg-white/10 px-4 py-1.5 text-sm font-semibold text-white ring-1 ring-white/25 transition hover:bg-white/20 {{ $focus }}">
                    Add tariff
                </a>
                <a href="{{ route('admin.news.index') }}"
                   class="inline-flex items-center rounded-full px-3 py-1.5 text-sm font-semibold text-slate-200 transition hover:text-white {{ $focus }}">
                    Manage news →
                </a>
            </div>
        </section>

        {{-- STAT CARDS --}}
        <div class="grid grid-cols-2 md:grid-cols-3 {{ $isSuperAdmin ? 'xl:grid-cols-6' : 'xl:grid-cols-5' }} gap-3 sm:gap-4">
            @foreach($stats as $s)
                <a href="{{ $s['href'] }}"
                   class="group rounded-2xl bg-white p-4 sm:p-5 shadow-sm border border-slate-100 transition hover:-translate-y-0.5 hover:shadow-md {{ $focus }}">
                    <p class="text-xs sm:text-sm font-medium text-slate-500">{{ $s['label'] }}</p>
                    <p class="mt-0.5 text-2xl sm:text-3xl font-extrabold tabular-nums tracking-tight text-[#0A2540]">{{ $s['value'] }}</p>
                    <p class="mt-1 text-xs text-slate-400 truncate">{{ $s['sub'] }}</p>
                </a>
            @endforeach
        </div>

        {{-- KONTEN UTAMA --}}
        <div class="grid grid-cols-1 {{ $isSuperAdmin ? 'lg:grid-cols-2' : '' }} gap-5">

            {{-- Perlu Perhatian --}}
            <section class="{{ $card }}">
                <div class="{{ $cardHead }}">
                    <div>
                        <h3 class="text-base font-bold text-[#0A2540]">Content requiring attention</h3>
                        <p class="mt-0.5 text-xs text-slate-500">News not updated for more than 30 days</p>
                    </div>
                </div>
                <ul class="space-y-2 px-3 pb-3">
                    @forelse($attentionNews as $item)
                        @php
                            $daysAgo  = $item->updated_at ? (int) $item->updated_at->diffInDays(now()) : 0;
                            $progress = min(100, ($daysAgo / 60) * 100);
                        @endphp
                        <li class="flex items-center justify-between gap-3 rounded-xl bg-[#f6f9fc] px-4 py-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#0A2540] truncate">{{ $item->title }}</p>
                                <p class="mt-1 text-xs text-slate-500">
                                    <span class="{{ $pillGray }} !bg-white">{{ $item->category }}</span>
                                    <span class="ml-1 font-semibold text-amber-700">{{ $daysAgo }} days ago</span>
                                </p>
                            </div>
                            <a href="{{ route('news.edit', $item->id) }}" class="{{ $btn }} !bg-white shrink-0">Update</a>
                        </li>
                    @empty
                        <li class="px-5 py-10 text-center">
                            <p class="text-sm font-semibold text-slate-700">All content is up to date</p>
                        </li>
                    @endforelse
                </ul>
            </section>

            {{-- Recent Activities (super admin) --}}
            @if($isSuperAdmin)
                <section class="{{ $card }}">
                    <div class="{{ $cardHead }}">
                        <div>
                            <h3 class="text-base font-bold text-[#0A2540]">Recent activities</h3>
                            <p class="mt-0.5 text-xs text-slate-500">5 latest logs</p>
                        </div>
                        <a href="{{ route('activity-logs.index') }}" class="shrink-0 rounded-full bg-[#eef5fb] px-3 py-1 text-xs font-semibold text-[#0A2540] transition hover:bg-[#dce8f5] {{ $focus }}">View all</a>
                    </div>
                    <ul class="px-5 pb-3">
                        @forelse($recentLogs as $log)
                            @php $color = $actionColors[$log->action] ?? 'bg-slate-50 text-slate-700 border-slate-200'; @endphp
                            <li class="flex items-start gap-3 py-2.5 {{ $loop->last ? '' : 'border-b border-slate-100' }}">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#0A2540] text-[11px] font-bold text-white" aria-hidden="true">
                                    {{ strtoupper(substr($log->user->name ?? 'S', 0, 1)) }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                        <p class="text-sm font-semibold text-[#0A2540]">{{ $log->user->name ?? 'System' }}</p>
                                        <span class="rounded-full border px-2 py-0.5 text-xs font-semibold capitalize {{ $color }}">{{ $log->action }}</span>
                                    </div>
                                    <p class="mt-0.5 text-xs text-slate-600 line-clamp-2">{{ $log->description }}</p>
                                    <p class="mt-0.5 text-xs text-slate-400">{{ optional($log->created_at)->diffForHumans() ?? '-' }}</p>
                                </div>
                            </li>
                        @empty
                            <li class="py-10 text-center text-sm text-slate-500">No recent activities.</li>
                        @endforelse
                    </ul>
                </section>
            @endif
        </div>

    </div>
</x-admin-layout>