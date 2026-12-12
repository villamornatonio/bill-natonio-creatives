<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PruneAnalytics extends Command
{
    protected $signature = 'analytics:prune';
    protected $description = 'Delete visitor analytics beyond the configured retention period';

    public function handle(): int
    {
        $cutoff = now()->subDays((int) config('analytics.retention_days', 90))->toDateString();

        DB::transaction(function () use ($cutoff): void {
            DB::table('analytics_visitor_daily')->where('date', '<', $cutoff)->delete();
            DB::table('analytics_referrer_daily')->where('date', '<', $cutoff)->delete();
            DB::table('analytics_page_daily')->where('date', '<', $cutoff)->delete();
        });

        $this->info("Pruned analytics data older than {$cutoff}.");

        return self::SUCCESS;
    }
}
