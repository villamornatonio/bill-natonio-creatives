<?php

namespace Tests\Feature;

use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\HomepageSection;

class PortfolioGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_exposes_visible_categories_and_images_in_order(): void
    {
        $category = GalleryCategory::create([
            'name' => 'Weddings',
            'slug' => 'weddings',
            'cover_image_path' => 'https://example.com/cover.jpg',
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        GalleryImage::create([
            'gallery_category_id' => $category->id,
            'image_path' => 'https://example.com/second.jpg',
            'alt_text' => 'Second photo',
            'sort_order' => 20,
            'is_visible' => true,
        ]);
        GalleryImage::create([
            'gallery_category_id' => $category->id,
            'image_path' => 'https://example.com/first.jpg',
            'alt_text' => 'First photo',
            'sort_order' => 10,
            'is_visible' => true,
        ]);
        GalleryImage::create([
            'gallery_category_id' => $category->id,
            'image_path' => 'https://example.com/hidden.jpg',
            'sort_order' => 30,
            'is_visible' => false,
        ]);

        $response = $this->getJson('/api/v1/homepage');

        $response->assertOk()
            ->assertJsonCount(1, 'portfolio_galleries')
            ->assertJsonPath('portfolio_galleries.0.slug', 'weddings')
            ->assertJsonPath('portfolio_galleries.0.cover_image', 'https://example.com/cover.jpg')
            ->assertJsonPath('portfolio_galleries.0.images.0.image', 'https://example.com/first.jpg')
            ->assertJsonPath('portfolio_galleries.0.images.1.image', 'https://example.com/second.jpg')
            ->assertJsonMissingPath('portfolio_galleries.0.images.2');
    }

    public function test_hidden_gallery_categories_are_not_exposed(): void
    {
        GalleryCategory::create([
            'name' => 'Private',
            'slug' => 'private',
            'is_visible' => false,
        ]);

        $this->getJson('/api/v1/homepage')
            ->assertOk()
            ->assertJsonPath('portfolio_galleries', []);
    }

    public function test_uploaded_homepage_image_paths_are_resolved_to_storage_urls(): void
    {
        HomepageSection::create([
            'section_key' => 'hero',
            'section_type' => 'hero',
            'title' => 'Hero',
            'content' => [
                'heading' => 'Hello',
                'description' => 'Description',
                'background_image' => 'homepage/test-image.jpg',
            ],
            'sort_order' => 10,
            'is_visible' => true,
        ]);

        $this->getJson('/api/v1/homepage')
            ->assertOk()
            ->assertJsonPath(
                'sections.0.content.background_image',
                url('storage/homepage/test-image.jpg'),
            );
    }

    public function test_homepage_api_has_shared_cache_headers(): void
    {
        $this->getJson('/api/v1/homepage')
            ->assertOk()
            ->assertHeader('Cache-Control', 'max-age=60, public, s-maxage=300, stale-while-revalidate=900');
    }

    public function test_homepage_settings_are_loaded_in_one_database_query(): void
    {
        $controller = app(\App\Http\Controllers\Api\HomepageController::class);
        $queries = 0;

        \Illuminate\Support\Facades\DB::listen(function ($query) use (&$queries): void {
            if (str_contains($query->sql, 'homepage_settings')) {
                $queries++;
            }
        });

        $method = new \ReflectionMethod($controller, 'getSettings');
        $method->invoke($controller);

        $this->assertSame(1, $queries);
    }
}
