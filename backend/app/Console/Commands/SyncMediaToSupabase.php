<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SyncMediaToSupabase extends Command
{
    protected $signature = 'site:sync-media
        {--source=public : Source storage disk}
        {--target=supabase : Target storage disk}
        {--overwrite : Replace objects that already exist}
        {--dry-run : List files without uploading}';
    protected $description = 'Copy local media files to the production storage disk';

    public function handle(): int
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $source */
        $source = Storage::disk((string) $this->option('source'));
        /** @var \Illuminate\Filesystem\FilesystemAdapter $target */
        $target = Storage::disk((string) $this->option('target'));
        $files = $source->allFiles();
        $uploaded = 0;
        $skipped = 0;

        foreach ($files as $file) {
            if (! $this->option('overwrite') && $target->exists($file)) {
                $skipped++;
                continue;
            }

            if ($this->option('dry-run')) {
                $this->line("Would upload {$file}");
                continue;
            }

            $stream = $source->readStream($file);

            if ($stream === false) {
                $this->error("Could not read {$file}.");

                return self::FAILURE;
            }

            try {
                $target->put($file, $stream, [
                    'visibility' => 'public',
                    'ContentType' => $source->mimeType($file) ?: 'application/octet-stream',
                ]);
                $uploaded++;
            } finally {
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }
        }

        $this->info(
            $this->option('dry-run')
                ? 'Dry run complete: no objects uploaded.'
                : "Uploaded {$uploaded} object(s); skipped {$skipped} existing object(s).",
        );

        return self::SUCCESS;
    }
}
