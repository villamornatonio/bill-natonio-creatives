<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class VisitorInsights extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Visitor Insights';
    protected static ?string $title = 'Visitor Insights';
    protected static ?int $navigationSort = 4;
    protected string $view = 'filament.pages.visitor-insights';

    protected function getViewData(): array
    {
        $start = now()->subDays(29)->startOfDay()->toDateString();
        $end = now()->toDateString();

        $pageViews = (int) DB::table('analytics_page_daily')
            ->whereBetween('date', [$start, $end])
            ->sum('page_views');
        $uniqueVisitors = (int) DB::table('analytics_visitor_daily')
            ->whereBetween('date', [$start, $end])
            ->distinct()
            ->count('visitor_hash');
        $pagesVisited = (int) DB::table('analytics_page_daily')
            ->whereBetween('date', [$start, $end])
            ->distinct()
            ->count('path');

        $topPages = DB::table('analytics_page_daily')
            ->select('path')
            ->selectRaw('SUM(page_views) as page_views')
            ->whereBetween('date', [$start, $end])
            ->groupBy('path')
            ->orderByDesc('page_views')
            ->limit(10)
            ->get()
            ->map(function (object $page) use ($start, $end): array {
                return [
                    'path' => $page->path,
                    'page_views' => (int) $page->page_views,
                    'visitors' => (int) DB::table('analytics_visitor_daily')
                        ->whereBetween('date', [$start, $end])
                        ->where('path', $page->path)
                        ->distinct()
                        ->count('visitor_hash'),
                ];
            });

        $referrers = DB::table('analytics_referrer_daily')
            ->select('referrer_host')
            ->selectRaw('SUM(visits) as visits')
            ->whereBetween('date', [$start, $end])
            ->groupBy('referrer_host')
            ->orderByDesc('visits')
            ->limit(8)
            ->get();

        $dailyViews = DB::table('analytics_page_daily')
            ->select('date')
            ->selectRaw('SUM(page_views) as page_views')
            ->whereBetween('date', [$start, $end])
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('page_views', 'date');

        $trend = $this->buildTrend($dailyViews, $start);

        return compact(
            'pageViews',
            'uniqueVisitors',
            'pagesVisited',
            'topPages',
            'referrers',
            'trend',
        );
    }

    private function buildTrend(Collection $dailyViews, string $start): array
    {
        return collect(range(0, 29))
            ->map(function (int $offset) use ($dailyViews, $start): array {
                $date = Carbon::parse($start)->addDays($offset);

                return [
                    'date' => $date->format('M j'),
                    'views' => (int) ($dailyViews[$date->toDateString()] ?? 0),
                ];
            })
            ->all();
    }
}
