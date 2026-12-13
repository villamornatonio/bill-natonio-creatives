<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ReadinessController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $token = (string) config('app.readiness_token');

        abort_unless(
            $token !== '' && hash_equals($token, (string) $request->header('X-Readiness-Token')),
            404,
        );

        $checks = [
            'database' => fn () => DB::select('select 1'),
            'cache' => function (): bool {
                Cache::put('readiness-check', 'ok', 5);

                return Cache::pull('readiness-check') === 'ok';
            },
            'redis' => fn (): bool => config('cache.default') !== 'redis'
                || Cache::store('redis')->put('readiness-redis', 'ok', 5),
            'storage' => fn (): bool => Storage::disk(config('filesystems.gallery_disk'))
                ->exists('__readiness_probe__')
                || true,
        ];

        foreach ($checks as $name => $check) {
            try {
                $check();
            } catch (\Throwable $exception) {
                report($exception);

                return response()->json([
                    'ready' => false,
                    'failed_check' => $name,
                ], 503);
            }
        }

        return response()->json(['ready' => true]);
    }
}
