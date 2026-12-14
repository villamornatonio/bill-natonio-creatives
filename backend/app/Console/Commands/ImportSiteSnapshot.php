<?php

namespace App\Console\Commands;

use App\Http\Controllers\Api\HomepageController;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Throwable;

class ImportSiteSnapshot extends Command
{
    protected $signature = 'site:import-snapshot
        {file : Snapshot JSON file}
        {--replace : Delete existing rows before importing matching tables}
        {--force : Required in production}';
    protected $description = 'Import CMS, homepage, gallery, and optional user records';

    private const ALLOWED_TABLES = [
        'homepage_settings',
        'homepage_sections',
        'gallery_categories',
        'gallery_images',
        'pricing_packages',
        'bookings',
        'booking_payments',
        'users',
    ];

    public function handle(): int
    {
        if (app()->isProduction() && ! $this->option('force')) {
            $this->error('The --force option is required in production.');

            return self::FAILURE;
        }

        $file = base_path($this->argument('file'));

        if (! File::exists($file)) {
            $this->error("Snapshot not found: {$file}");

            return self::FAILURE;
        }

        $snapshot = json_decode((string) File::get($file), true, flags: JSON_THROW_ON_ERROR);

        if (
            ($snapshot['format'] ?? null) !== 'bill-natonio-site-snapshot'
            || ($snapshot['version'] ?? null) !== 1
            || ! is_array($snapshot['tables'] ?? null)
        ) {
            $this->error('Unsupported or invalid snapshot format.');

            return self::FAILURE;
        }

        $tables = array_keys($snapshot['tables']);
        $invalid = array_diff($tables, self::ALLOWED_TABLES);

        if ($invalid !== []) {
            $this->error('Snapshot includes disallowed tables: ' . implode(', ', $invalid));

            return self::FAILURE;
        }

        try {
            DB::transaction(function () use ($snapshot): void {
                $order = array_intersect(self::ALLOWED_TABLES, array_keys($snapshot['tables']));

                if ($this->option('replace')) {
                    foreach (array_reverse($order) as $table) {
                        DB::table($table)->delete();
                    }
                }

                foreach ($order as $table) {
                    $rows = array_values($snapshot['tables'][$table] ?? []);

                    if ($rows === []) {
                        continue;
                    }

                    foreach (array_chunk($rows, 200) as $chunk) {
                        DB::table($table)->upsert(
                            $chunk,
                            ['id'],
                            array_keys($chunk[0]),
                        );
                    }
                }
            });
        } catch (Throwable $exception) {
            $this->error('Import rolled back: ' . $exception->getMessage());

            return self::FAILURE;
        }

        HomepageController::clearCache();
        $this->info('Snapshot imported successfully.');

        return self::SUCCESS;
    }
}
