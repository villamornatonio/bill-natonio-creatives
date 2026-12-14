<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use App\Models\HomepageSetting;
use App\Models\GalleryCategory;
use App\Models\PricingPackage;
use App\Support\StorageUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class HomepageController extends Controller
{
    private const CACHE_KEY = 'homepage:content';
    private const CACHE_TTL = 60 * 60; // 1 hour

    /**
     * Get complete homepage content
     */
    public function index(): JsonResponse
    {
        // Try to get from cache
        $content = Cache::get(self::CACHE_KEY);

        if ($content) {
            return response()->json($content)
                ->header('Cache-Control', 'public, max-age=60, s-maxage=300, stale-while-revalidate=900')
                ->header('Vary', 'Origin');
        }

        // Build homepage content
        $content = [
            'settings' => $this->getSettings(),
            'sections' => $this->getSections(),
            'portfolio_galleries' => $this->getPortfolioGalleries(),
            'pricing_packages' => $this->getPricingPackages(),
        ];

        // Cache for 1 hour
        Cache::put(self::CACHE_KEY, $content, self::CACHE_TTL);

        return response()->json($content)
            ->header('Cache-Control', 'public, max-age=60, s-maxage=300, stale-while-revalidate=900')
            ->header('Vary', 'Origin');
    }

    /**
     * Get homepage settings
     */
    private function getSettings(): array
    {
        $settings = HomepageSetting::query()
            ->whereIn('key', [
                'website_name',
                'website_tagline',
                'website_description',
                'footer_description',
                'contact_email',
                'instagram_handle',
                'instagram_url',
                'facebook_url',
                'location',
            ])
            ->get()
            ->keyBy('key');

        $value = fn (string $key, mixed $default = null): mixed => $settings->get($key)?->value ?? $default;

        return [
            'website_name' => $value('website_name', 'Bill Natonio Creatives'),
            'website_tagline' => $value('website_tagline'),
            'website_description' => $value('website_description'),
            'footer_description' => $value('footer_description'),
            'contact_email' => $value('contact_email'),
            'instagram_handle' => $value('instagram_handle'),
            'instagram_url' => $value('instagram_url'),
            'facebook_url' => $value('facebook_url'),
            'location' => $value('location'),
        ];
    }

    /**
     * Get homepage sections in order
     */
    private function getSections(): array
    {
        return HomepageSection::visible()
            ->ordered()
            ->get()
            ->map(function (HomepageSection $section): array {
                $content = $section->content;

                foreach (['background_image', 'main_portrait'] as $imageKey) {
                    if (isset($content[$imageKey])) {
                        $content[$imageKey] = StorageUrl::resolve($content[$imageKey]);
                    }
                }

                foreach (['collage_images', 'images'] as $listKey) {
                    if (! isset($content[$listKey]) || ! is_array($content[$listKey])) {
                        continue;
                    }

                    $content[$listKey] = array_map(
                        fn ($image) => is_array($image)
                            ? [...$image, 'url' => StorageUrl::resolve($image['url'] ?? null)]
                            : StorageUrl::resolve($image),
                        $content[$listKey],
                    );
                }

                foreach (['categories', 'stories'] as $itemsKey) {
                    if (! isset($content[$itemsKey]) || ! is_array($content[$itemsKey])) {
                        continue;
                    }

                    $content[$itemsKey] = array_map(
                        fn (array $item): array => [
                            ...$item,
                            'image' => StorageUrl::resolve($item['image'] ?? null),
                        ],
                        $content[$itemsKey],
                    );
                }

                return [
                    'id' => $section->id,
                    'key' => $section->section_key,
                    'type' => $section->section_type,
                    'title' => $section->title,
                    'content' => $content,
                    'sort_order' => $section->sort_order,
                ];
            })
            ->toArray();
    }

    private function getPortfolioGalleries(): array
    {
        return GalleryCategory::query()
            ->where('is_visible', true)
            ->with(['visibleImages'])
            ->orderBy('sort_order')
            ->get()
            ->map(fn (GalleryCategory $category): array => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'cover_image' => $category->coverImageUrl(),
                'images' => $category->visibleImages->map(fn ($image): array => [
                    'id' => $image->id,
                    'image' => $image->imageUrl(),
                    'alt' => $image->alt_text ?: $category->name,
                    'caption' => $image->caption,
                ])->all(),
            ])
            ->all();
    }

    private function getPricingPackages(): array
    {
        return PricingPackage::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'price_label', 'description', 'features', 'is_featured'])
            ->toArray();
    }

    /**
     * Clear homepage cache (call after updates)
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}

