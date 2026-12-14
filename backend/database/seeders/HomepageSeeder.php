<?php

namespace Database\Seeders;

use App\Models\HomepageSection;
use App\Models\HomepageSetting;
use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use App\Models\PricingPackage;
use Illuminate\Database\Seeder;

class HomepageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Global website settings
        HomepageSetting::updateOrCreate(
            ['key' => 'website_name'],
            ['value' => 'Bill Natonio Creatives', 'type' => 'string']
        );

        HomepageSetting::updateOrCreate(
            ['key' => 'website_tagline'],
            ['value' => 'Photography and Visual Storytelling', 'type' => 'string']
        );

        HomepageSetting::updateOrCreate(
            ['key' => 'website_description'],
            ['value' => 'Bill Natonio Creatives captures honest moments, genuine connections and the beauty in everything around us.', 'type' => 'string']
        );

        HomepageSetting::updateOrCreate(
            ['key' => 'footer_description'],
            ['value' => 'Honest photographs. Real connections. Stories worth keeping.', 'type' => 'string']
        );

        HomepageSetting::updateOrCreate(
            ['key' => 'contact_email'],
            ['value' => 'hello@billnatonio.photo', 'type' => 'string']
        );

        HomepageSetting::updateOrCreate(
            ['key' => 'instagram_handle'],
            ['value' => 'billnatoniocreatives', 'type' => 'string']
        );

        HomepageSetting::updateOrCreate(
            ['key' => 'instagram_url'],
            ['value' => 'https://instagram.com/billnatoniocreatives', 'type' => 'string']
        );

        HomepageSetting::updateOrCreate(
            ['key' => 'facebook_url'],
            ['value' => 'https://www.facebook.com/billnatoniocreatives', 'type' => 'string']
        );

        HomepageSetting::updateOrCreate(
            ['key' => 'location'],
            ['value' => 'Auckland, New Zealand', 'type' => 'string']
        );

        foreach ([
            [
                'name' => 'Essential',
                'price_label' => 'From NZ$1,500',
                'description' => 'A focused photography session for a smaller story or intimate occasion.',
                'features' => ['Consultation', 'Location guidance', 'Edited high-resolution gallery'],
                'is_featured' => false,
            ],
            [
                'name' => 'Signature',
                'price_label' => 'From NZ$2,800',
                'description' => 'A complete collection for couples, weddings, and meaningful milestones.',
                'features' => ['Planning consultation', 'Extended coverage', 'Online gallery', 'Print release for personal use'],
                'is_featured' => true,
            ],
            [
                'name' => 'Full Story',
                'price_label' => 'Custom quote',
                'description' => 'Extended coverage and visual storytelling tailored to larger or multi-day events.',
                'features' => ['Custom coverage plan', 'Second location or day', 'Priority editing', 'Travel options available'],
                'is_featured' => false,
            ],
        ] as $index => $package) {
            PricingPackage::updateOrCreate(
                ['name' => $package['name']],
                [...$package, 'sort_order' => ($index + 1) * 10, 'is_visible' => true],
            );
        }

        // Hero section
        HomepageSection::updateOrCreate(
            ['section_key' => 'hero'],
            [
                'section_type' => 'hero',
                'title' => 'Hero Section',
                'content' => [
                    'heading' => 'Capturing Real Moments.',
                    'description' => "I'm Bill, a photographer and storyteller. I capture honest moments, genuine connections and the beauty in everything around us.",
                    'background_image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=2000',
                    'primary_button_text' => 'View portfolio',
                    'primary_button_url' => '#portfolio',
                    'secondary_button_text' => 'Read stories',
                    'secondary_button_url' => '#stories',
                    'location_text' => 'Auckland · New Zealand · Available to travel',
                    'is_visible' => true,
                ],
                'sort_order' => 10,
                'is_visible' => HomepageSection::where('section_key', 'hero')->value('is_visible') ?? true,
            ]
        );

        $galleries = [
            [
                'name' => 'Weddings',
                'slug' => 'weddings',
                'cover' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=900',
                'images' => [
                    'https://images.unsplash.com/photo-1519741497674-611481863552?w=1400',
                    'https://images.unsplash.com/photo-1537633552985-df8429e8048b?w=1400',
                    'https://images.unsplash.com/photo-1606800052052-a08af7148866?w=1400',
                ],
            ],
            [
                'name' => 'Portraits',
                'slug' => 'portraits',
                'cover' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=900',
                'images' => [
                    'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=1400',
                    'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=1400',
                    'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=1400',
                ],
            ],
            [
                'name' => 'Events',
                'slug' => 'events',
                'cover' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=900',
                'images' => [
                    'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=1400',
                    'https://images.unsplash.com/photo-1507504031003-b417219a0fde?w=1400',
                    'https://images.unsplash.com/photo-1521337581100-8ca9a73a5f79?w=1400',
                ],
            ],
            [
                'name' => 'Family',
                'slug' => 'family',
                'cover' => 'https://images.unsplash.com/photo-1511895426328-dc8714191300?w=900',
                'images' => [
                    'https://images.unsplash.com/photo-1511895426328-dc8714191300?w=1400',
                    'https://images.unsplash.com/photo-1472162072942-cd5147eb3902?w=1400',
                    'https://images.unsplash.com/photo-1542385151-efd9000785a0?w=1400',
                ],
            ],
            [
                'name' => 'Couples',
                'slug' => 'couples',
                'cover' => 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=900',
                'images' => [
                    'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=1400',
                    'https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?w=1400',
                    'https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=1400',
                ],
            ],
        ];

        foreach ($galleries as $index => $gallery) {
            $category = GalleryCategory::updateOrCreate(
                ['slug' => $gallery['slug']],
                [
                    'name' => $gallery['name'],
                    'description' => "{$gallery['name']} photography by Bill Natonio Creatives.",
                    'cover_image_path' => $gallery['cover'],
                    'sort_order' => ($index + 1) * 10,
                    'is_visible' => GalleryCategory::where('slug', $gallery['slug'])->value('is_visible') ?? true,
                ],
            );

            foreach ($gallery['images'] as $imageIndex => $imageUrl) {
                GalleryImage::updateOrCreate(
                    [
                        'gallery_category_id' => $category->id,
                        'image_path' => $imageUrl,
                    ],
                    [
                        'alt_text' => "{$gallery['name']} photograph " . ($imageIndex + 1),
                        'sort_order' => ($imageIndex + 1) * 10,
                        'is_visible' => GalleryImage::where('gallery_category_id', $category->id)
                            ->where('image_path', $imageUrl)
                            ->value('is_visible') ?? true,
                    ],
                );
            }
        }

        // About section
        HomepageSection::updateOrCreate(
            ['section_key' => 'about'],
            [
                'section_type' => 'about',
                'title' => 'About the Photographer',
                'content' => [
                    'heading' => "Hi, I'm Bill.",
                    'introduction' => 'Photography has given me a way to slow down and notice the moments that matter. I\'m drawn to genuine emotion, beautiful light and the small details that tell a bigger story. My approach is relaxed, thoughtful and always centred on people.',
                    'main_portrait' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=900',
                    'collage_images' => [
                        ['url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=700'],
                        ['url' => 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=700'],
                    ],
                    'statistics' => [
                        ['label' => 'People', 'value' => 'First approach'],
                        ['label' => 'Real', 'value' => 'Moments captured'],
                        ['label' => 'Always', 'value' => 'Made with care'],
                    ],
                    'button_text' => 'More about me',
                    'button_url' => '#contact',
                    'is_visible' => true,
                ],
                'sort_order' => 30,
                'is_visible' => HomepageSection::where('section_key', 'about')->value('is_visible') ?? true,
            ]
        );

        HomepageSection::updateOrCreate(
            ['section_key' => 'pricing'],
            [
                'section_type' => 'pricing',
                'title' => 'Pricing',
                'content' => [
                    'heading' => 'Photography packages',
                    'description' => 'Every story is different. These starting points can be tailored after we discuss your date, locations, and coverage needs.',
                    'is_visible' => true,
                ],
                'sort_order' => 35,
                'is_visible' => HomepageSection::where('section_key', 'pricing')->value('is_visible') ?? true,
            ],
        );

        // Portfolio categories section
        HomepageSection::updateOrCreate(
            ['section_key' => 'portfolio_categories'],
            [
                'section_type' => 'portfolio_categories',
                'title' => 'Portfolio Categories',
                'content' => [
                    'heading' => 'Explore my work',
                    'show_categories' => [
                        'weddings',
                        'portraits',
                        'events',
                        'family',
                        'couples',
                    ],
                    'categories' => [
                        ['name' => 'Weddings', 'image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=700', 'url' => '#contact'],
                        ['name' => 'Portraits', 'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=700', 'url' => '#contact'],
                        ['name' => 'Events', 'image' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=700', 'url' => '#contact'],
                        ['name' => 'Family', 'image' => 'https://images.unsplash.com/photo-1511895426328-dc8714191300?w=700', 'url' => '#contact'],
                        ['name' => 'Couples', 'image' => 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=700', 'url' => '#contact'],
                    ],
                    'is_visible' => true,
                ],
                'sort_order' => 20,
                'is_visible' => HomepageSection::where('section_key', 'portfolio_categories')->value('is_visible') ?? true,
            ]
        );

        // Latest stories section
        HomepageSection::updateOrCreate(
            ['section_key' => 'latest_stories'],
            [
                'section_type' => 'latest_stories',
                'title' => 'Latest Stories',
                'content' => [
                    'heading' => 'Latest stories',
                    'limit' => 4,
                    'stories' => [
                        ['category' => 'Weddings', 'title' => 'The moments between the moments', 'description' => 'Stories, details and memories worth keeping.', 'image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=900'],
                        ['category' => 'Behind the lens', 'title' => 'What I bring to a wedding day', 'description' => 'A look at my photography approach.', 'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=700'],
                        ['category' => 'Couples', 'title' => 'Making space for natural connection', 'description' => 'Simple guidance, genuine moments.', 'image' => 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=700'],
                        ['category' => 'Family', 'title' => 'Photographs that feel like home', 'description' => 'Keeping the everyday memories close.', 'image' => 'https://images.unsplash.com/photo-1511895426328-dc8714191300?w=700'],
                    ],
                    'is_visible' => true,
                ],
                'sort_order' => 40,
                'is_visible' => HomepageSection::where('section_key', 'latest_stories')->value('is_visible') ?? true,
            ]
        );

        // Instagram gallery section
        HomepageSection::updateOrCreate(
            ['section_key' => 'instagram_gallery'],
            [
                'section_type' => 'instagram_gallery',
                'title' => 'Instagram Gallery',
                'content' => [
                    'heading' => 'Follow my journey',
                    'images' => [
                        ['url' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=400'],
                        ['url' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=400'],
                        ['url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400'],
                        ['url' => 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=400'],
                        ['url' => 'https://images.unsplash.com/photo-1511895426328-dc8714191300?w=400'],
                    ],
                    'is_visible' => true,
                ],
                'sort_order' => 50,
                'is_visible' => HomepageSection::where('section_key', 'instagram_gallery')->value('is_visible') ?? true,
            ]
        );

        // Newsletter section
        HomepageSection::updateOrCreate(
            ['section_key' => 'newsletter'],
            [
                'section_type' => 'newsletter',
                'title' => 'Newsletter',
                'content' => [
                    'heading' => 'Stay inspired',
                    'description' => 'Occasional stories, recent work and photography updates.',
                    'is_visible' => true,
                ],
                'sort_order' => 60,
                'is_visible' => HomepageSection::where('section_key', 'newsletter')->value('is_visible') ?? true,
            ]
        );

        // Footer section
        HomepageSection::updateOrCreate(
            ['section_key' => 'footer'],
            [
                'section_type' => 'footer',
                'title' => 'Footer',
                'content' => [
                    'copyright_text' => '© 2026 Bill Natonio Creatives',
                    'location_text' => 'Auckland, New Zealand',
                    'availability_text' => 'Available for travel',
                    'is_visible' => true,
                ],
                'sort_order' => 70,
                'is_visible' => HomepageSection::where('section_key', 'footer')->value('is_visible') ?? true,
            ]
        );
    }
}

