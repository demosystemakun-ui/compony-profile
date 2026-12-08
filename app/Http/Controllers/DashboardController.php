<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Gallery;
use App\Models\News;
use App\Models\PageVisit;
use App\Models\ShippingRoute;
use App\Models\Tariff;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /** Kunci cache statistik. Hapus lewat Cache::forget() setelah berita/tarif berubah. */
    public const STATS_CACHE_KEY = 'dashboard:stats';

   public function index()
{
    $user = auth()->user();
    $isSuperAdmin = $user ? method_exists($user, 'isSuperAdmin') && $user->isSuperAdmin() : false;
    $stale = now()->subDays(30);
    $todayStart = now()->startOfDay();
    $todayEnd = now()->endOfDay();

    // TTL naik 60s -> 300s, stale-while-revalidate kalau Laravel 11+
    $stats = Cache::remember(self::STATS_CACHE_KEY, 300, function () use ($stale, $todayStart, $todayEnd) {
        $aggregate = 'count(*) as total, max(updated_at) as last_update, '
                   . 'sum(case when updated_at < ? then 1 else 0 end) as stale';

        $news    = News::selectRaw($aggregate, [$stale])->first();
        $tariff  = Tariff::selectRaw($aggregate, [$stale])->first();
        $gallery = Gallery::selectRaw($aggregate, [$stale])->first();

        $todayVisits = PageVisit::whereBetween('visited_at', [$todayStart, $todayEnd])->count();
        $todayUniqueIps = PageVisit::whereBetween('visited_at', [$todayStart, $todayEnd])
            ->distinct('ip_address')->count('ip_address');

        return [
            'totalNews'    => $news ? (int) $news->total : 0,
            'lastNewsAt'   => $news && $news->last_update ? (string) $news->last_update : null,
            'staleNews'    => $news ? (int) $news->stale : 0,
            'totalTariffs' => $tariff ? (int) $tariff->total : 0,
            'lastTariffAt' => $tariff && $tariff->last_update ? (string) $tariff->last_update : null,
            'staleTariffs' => $tariff ? (int) $tariff->stale : 0,
            'totalGallery' => $gallery ? (int) $gallery->total : 0,
            'lastGalleryAt'=> $gallery && $gallery->last_update ? (string) $gallery->last_update : null,
            'totalRoutes'  => ShippingRoute::count(),
            'activeRoutes' => ShippingRoute::where('is_active', true)->count(),
            'lastRouteAt'  => optional(ShippingRoute::latest('updated_at')->first())->updated_at?->toDateTimeString(),
            'todayVisits'  => (int) $todayVisits,
            'todayUniqueIps' => (int) $todayUniqueIps,
            'totalUsers'   => User::count(),
        ];
    });

    // Hanya 2 query di luar cache
    $attentionNews = News::where('updated_at', '<', $stale)
        ->orderBy('updated_at')->limit(5)
        ->get(['id', 'title', 'category', 'updated_at']);

    $recentLogs = $isSuperAdmin
        ? ActivityLog::with('user:id,name')->latest()->limit(5)->get()
        : collect();

    return view('dashboard', [
        'isSuperAdmin'  => $isSuperAdmin,
        'totalNews'     => $stats['totalNews'],
        'totalTariffs'  => $stats['totalTariffs'],
        'totalGallery'  => $stats['totalGallery'],
        'totalRoutes'   => $stats['totalRoutes'],
        'activeRoutes'  => $stats['activeRoutes'],
        'todayVisits'   => $stats['todayVisits'],
        'todayUniqueIps'=> $stats['todayUniqueIps'],
        'totalUsers'    => $stats['totalUsers'],
        'staleNews'     => $stats['staleNews'],
        'staleTariffs'  => $stats['staleTariffs'],
        'lastNewsAgo'   => $stats['lastNewsAt']    ? Carbon::parse($stats['lastNewsAt'])->diffForHumans()    : 'Belum ada',
        'lastTariffAgo' => $stats['lastTariffAt']  ? Carbon::parse($stats['lastTariffAt'])->diffForHumans()  : 'Belum ada',
        'lastGalleryAgo'=> $stats['lastGalleryAt'] ? Carbon::parse($stats['lastGalleryAt'])->diffForHumans() : 'Belum ada',
        'lastRouteAgo'  => $stats['lastRouteAt']   ? Carbon::parse($stats['lastRouteAt'])->diffForHumans()   : 'Belum ada',
        'attentionNews' => $attentionNews,
        'recentLogs'    => $recentLogs,
        'actionColors'  => [
            'created' => 'bg-green-50 text-green-700 border-green-200',
            'updated' => 'bg-blue-50 text-blue-700 border-blue-200',
            'deleted' => 'bg-red-50 text-red-700 border-red-200',
            'login'   => 'bg-purple-50 text-purple-700 border-purple-200',
            'logout'  => 'bg-gray-50 text-gray-700 border-gray-200',
        ],
    ]);
}
}