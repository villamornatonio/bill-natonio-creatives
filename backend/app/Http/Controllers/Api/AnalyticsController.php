<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAnalyticsBatchRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AnalyticsController extends Controller
{
    public function store(StoreAnalyticsBatchRequest $request): JsonResponse
    {
        $events = collect($request->validated('events'));
        $visitorHash = hash_hmac(
            'sha256',
            $request->validated('visitor_id') . '|' . now()->toDateString(),
            (string) config('app.key'),
        );
        $timestamps = ['created_at' => now(), 'updated_at' => now()];

        $pageRows = $events
            ->groupBy(fn (array $event): string => $this->normalizePath($event['path']))
            ->map(fn ($group, string $path): array => [
                'date' => now()->toDateString(),
                'path' => $path,
                'page_views' => $group->count(),
                ...$timestamps,
            ])
            ->values()
            ->all();

        $visitorRows = $events
            ->pluck('path')
            ->map(fn (string $path): array => [
                'date' => now()->toDateString(),
                'path' => $this->normalizePath($path),
                'visitor_hash' => $visitorHash,
            ])
            ->unique(fn (array $row): string => $row['path'])
            ->values()
            ->all();

        $referrerRows = $events
            ->map(fn (array $event): ?string => $this->referrerHost($event['referrer'] ?? null))
            ->filter()
            ->groupBy(fn (string $host): string => $host)
            ->map(fn ($group, string $host): array => [
                'date' => now()->toDateString(),
                'referrer_host' => $host,
                'visits' => $group->count(),
                ...$timestamps,
            ])
            ->values()
            ->all();

        DB::transaction(function () use ($pageRows, $visitorRows, $referrerRows): void {
            DB::table('analytics_page_daily')->upsert(
                $pageRows,
                ['date', 'path'],
                ['page_views' => DB::raw('analytics_page_daily.page_views + excluded.page_views'), 'updated_at'],
            );

            if ($visitorRows !== []) {
                DB::table('analytics_visitor_daily')->insertOrIgnore($visitorRows);
            }

            if ($referrerRows !== []) {
                DB::table('analytics_referrer_daily')->upsert(
                    $referrerRows,
                    ['date', 'referrer_host'],
                    ['visits' => DB::raw('analytics_referrer_daily.visits + excluded.visits'), 'updated_at'],
                );
            }
        });

        return response()->json(['accepted' => count($request->validated('events'))], 202);
    }

    private function normalizePath(string $path): string
    {
        $fragment = parse_url($path, PHP_URL_FRAGMENT);
        $path = Str::limit(parse_url($path, PHP_URL_PATH) ?: '/', 240);

        return Str::of($path . ($fragment ? "#{$fragment}" : ''))
            ->limit(255)
            ->toString();
    }

    private function referrerHost(?string $referrer): ?string
    {
        if (! $referrer) {
            return null;
        }

        $host = parse_url($referrer, PHP_URL_HOST);

        if (! $host || $host === parse_url((string) config('app.frontend_url'), PHP_URL_HOST)) {
            return null;
        }

        return Str::lower(Str::limit($host, 255));
    }
}
