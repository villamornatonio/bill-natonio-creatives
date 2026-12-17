<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ValidateProductionConfig extends Command
{
    protected $signature = 'deploy:validate
        {--skip-connectivity : Validate configuration without connecting to external services}';

    protected $description = 'Validate required production Laravel deployment configuration';

    public function handle(): int
    {
        $errors = [];

        if (config('app.env') !== 'production') {
            $errors[] = 'APP_ENV must be production.';
        }
        if (config('app.debug')) {
            $errors[] = 'APP_DEBUG must be false.';
        }
        if (! str_starts_with((string) config('app.url'), 'https://')) {
            $errors[] = 'APP_URL must be an HTTPS URL.';
        }
        if (! config('app.key')) {
            $errors[] = 'APP_KEY is required.';
        }
        if (
            config('database.default') !== 'pgsql'
            || blank(env('DB_URL'))
                && (blank(env('DB_HOST')) || blank(env('DB_DATABASE')))
        ) {
            $errors[] = 'Production requires PostgreSQL via DB_URL or DB_HOST and DB_DATABASE.';
        }
        if (! config('session.secure') || ! config('session.http_only')) {
            $errors[] = 'Secure, HTTP-only session cookies are required.';
        }
        if (! config('session.encrypt')) {
            $errors[] = 'Encrypted session storage is required.';
        }
        if (config('filesystems.gallery_disk') !== 'supabase') {
            $errors[] = 'GALLERY_DISK must be supabase in production.';
        }
        if (config('filesystems.livewire_temporary_upload_disk') !== 'supabase') {
            $errors[] = 'LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK must be supabase in production.';
        }
        foreach ([
            'key' => config('filesystems.disks.supabase.key'),
            'secret' => config('filesystems.disks.supabase.secret'),
            'bucket' => config('filesystems.disks.supabase.bucket'),
            'endpoint' => config('filesystems.disks.supabase.endpoint'),
            'public URL' => config('filesystems.disks.supabase.url'),
        ] as $label => $value) {
            if (blank($value)) {
                $errors[] = "Supabase Storage {$label} is missing.";
            }
        }
        if (! config('services.recaptcha.secret')) {
            $errors[] = 'RECAPTCHA_SECRET_KEY is required.';
        }
        if (! env('FRONTEND_PRODUCTION_URL')) {
            $errors[] = 'FRONTEND_PRODUCTION_URL is required for CORS.';
        }
        if (config('mail.default') === 'log') {
            $errors[] = 'Production mail must use a real mailer, not log.';
        }
        if (config('queue.default') !== 'sync' && ! env('HAS_QUEUE_WORKER')) {
            $errors[] = 'A non-sync queue requires a separately managed worker.';
        }
        if (config('cache.default') !== 'redis') {
            $errors[] = 'CACHE_STORE must be redis so production cache and rate limits are shared.';
        }
        if (! env('REDIS_URL') && ! env('REDIS_HOST')) {
            $errors[] = 'REDIS_URL or REDIS_HOST is required for Upstash Redis.';
        }

        if (! $this->option('skip-connectivity')) {
            try {
                DB::select('select 1');
                Cache::put('deploy-readiness', true, 10);
                Cache::pull('deploy-readiness');
                Storage::disk('supabase')->exists('__readiness_probe__');
            } catch (\Throwable $exception) {
                $errors[] = 'Dependency check failed: '.$exception->getMessage();
            }
        }

        if ($errors !== []) {
            foreach ($errors as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $this->info('Production configuration is valid.');

        return self::SUCCESS;
    }
}
