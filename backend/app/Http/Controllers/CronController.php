<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class CronController extends Controller
{
    public function pruneAnalytics(Request $request): JsonResponse
    {
        $secret = (string) config('app.cron_secret');

        abort_unless(
            $secret !== ''
            && hash_equals($secret, (string) $request->bearerToken()),
            404,
        );

        Artisan::call('analytics:prune');

        return response()->json([
            'status' => 'ok',
            'output' => trim(Artisan::output()),
        ]);
    }
}
