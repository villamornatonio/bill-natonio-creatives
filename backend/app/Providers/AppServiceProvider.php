<?php

namespace App\Providers;

use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use App\Models\HomepageSection;
use App\Models\HomepageSetting;
use App\Models\PricingPackage;
use App\Observers\GalleryObserver;
use App\Observers\HomepageSectionObserver;
use App\Observers\HomepageSettingObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        config()->set('livewire.temporary_file_upload.rules', [
            'required',
            'file',
            'max:20480',
        ]);

        // Register model observers
        HomepageSection::observe(HomepageSectionObserver::class);
        HomepageSetting::observe(HomepageSettingObserver::class);
        GalleryCategory::observe(GalleryObserver::class);
        GalleryImage::observe(GalleryObserver::class);
        PricingPackage::observe(GalleryObserver::class);

        if (config('filesystems.livewire_temporary_upload_disk')) {
            config()->set(
                'livewire.temporary_file_upload.disk',
                config('filesystems.livewire_temporary_upload_disk'),
            );
        }
    }
}
