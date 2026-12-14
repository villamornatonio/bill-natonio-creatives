<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ExportSiteSnapshot extends Command
{
    protected $signature = 'site:export-snapshot
        {--output=storage/app/site-migration/site-snapshot.json : Local output file}
        {--include-users : Include administrator accounts and password hashes}';
    protected $description = 'Export CMS, homepage, and gallery data for production import';

    private const TABLES = [
        'homepage_settings',
        'homepage_sections',
        'gallery_categories',
        'gallery_images',
        'pricing_packages',
        'bookings',
        'booking_payments',
    ];

    public function handle(): int
    {
        $tables = self::TABLES;

        if ($this->option('include-users')) {
            $tables[] = 'users';
        }

        $data = [];

        foreach ($tables as $table) {
            $data[$table] = DB::table($table)->orderBy('id')->get()->map(
                fn (object $row): array => (array) $row,
            )->all();
        }

        $output = base_path((string) $this->option('output'));
        File::ensureDirectoryExists(dirname($output));
        File::put($output, json_encode([
            'format' => 'bill-natonio-site-snapshot',
            'version' => 1,
            'created_at' => now()->toIso8601String(),
            'tables' => $data,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));

        $this->info("Exported " . count($data) . " table(s) to {$output}.");

        if ($this->option('include-users')) {
            $this->warn('The snapshot contains password hashes and must not be committed, shared, or left on disk.');
        }

        return self::SUCCESS;
    }
}
