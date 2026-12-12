<?php

namespace App\Console\Commands;

use App\Http\Controllers\Api\HomepageController;
use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use App\Models\HomepageSection;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MigrateRemoteImages extends Command
{
    protected $signature = 'media:migrate-remote-images';
    protected $description = 'Copy remote homepage and gallery images into the configured gallery storage disk';

    public function handle(): int
    {
        $migrated = 0;

        HomepageSection::query()->each(function (HomepageSection $section) use (&$migrated): void {
            $content = $section->content;

            foreach (['background_image', 'main_portrait'] as $key) {
                if (isset($content[$key]) && is_string($content[$key])) {
                    $content[$key] = $this->migrateUrl($content[$key], 'homepage', $migrated);
                }
            }

            foreach (['collage_images', 'images'] as $key) {
                if (! isset($content[$key]) || ! is_array($content[$key])) {
                    continue;
                }

                $content[$key] = array_map(
                    fn ($item) => is_array($item)
                        ? [...$item, 'url' => $this->migrateUrl($item['url'] ?? '', 'homepage', $migrated)]
                        : ['url' => $this->migrateUrl((string) $item, 'homepage', $migrated)],
                    $content[$key],
                );
            }

            foreach (['categories', 'stories'] as $key) {
                if (! isset($content[$key]) || ! is_array($content[$key])) {
                    continue;
                }

                $content[$key] = array_map(
                    fn (array $item): array => [
                        ...$item,
                        'image' => $this->migrateUrl($item['image'] ?? '', 'homepage', $migrated),
                    ],
                    $content[$key],
                );
            }

            if ($content !== $section->content) {
                $section->update(['content' => $content]);
            }
        });

        GalleryCategory::query()->each(function (GalleryCategory $category) use (&$migrated): void {
            $path = $this->migrateUrl($category->cover_image_path ?? '', 'portfolio/covers', $migrated);
            if ($path !== $category->cover_image_path) {
                $category->update(['cover_image_path' => $path]);
            }
        });

        GalleryImage::query()->each(function (GalleryImage $image) use (&$migrated): void {
            $path = $this->migrateUrl($image->image_path, 'portfolio/images', $migrated);
            if ($path !== $image->image_path) {
                $image->update(['image_path' => $path]);
            }
        });

        HomepageController::clearCache();
        $this->info("Migrated {$migrated} remote image(s).");

        return self::SUCCESS;
    }

    private function migrateUrl(string $url, string $directory, int &$migrated): string
    {
        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return $url;
        }

        try {
            $response = Http::timeout(30)->retry(2, 500)->get($url)->throw();
            $contentType = strtolower((string) $response->header('Content-Type'));
            $extension = match (true) {
                str_contains($contentType, 'webp') => 'webp',
                str_contains($contentType, 'png') => 'png',
                str_contains($contentType, 'gif') => 'gif',
                str_contains($contentType, 'avif') => 'avif',
                default => 'jpg',
            };
            $path = "{$directory}/" . hash('sha256', $url) . ".{$extension}";

            /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
            $disk = Storage::disk(config('filesystems.gallery_disk'));
            $disk->put($path, $response->body(), ['visibility' => 'public']);
            $migrated++;

            return $path;
        } catch (Throwable $exception) {
            $this->warn("Could not migrate {$url}: {$exception->getMessage()}");

            return $url;
        }
    }
}
