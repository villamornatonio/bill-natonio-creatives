<?php

namespace App\Observers;

use App\Http\Controllers\Api\HomepageController;
use App\Models\HomepageSection;
use Illuminate\Support\Facades\Cache;

class HomepageSectionObserver
{
    /**
     * Clear homepage cache when section is created
     */
    public function created(HomepageSection $homepageSection): void
    {
        HomepageController::clearCache();
    }

    /**
     * Clear homepage cache when section is updated
     */
    public function updated(HomepageSection $homepageSection): void
    {
        HomepageController::clearCache();
    }

    /**
     * Clear homepage cache when section is deleted
     */
    public function deleted(HomepageSection $homepageSection): void
    {
        HomepageController::clearCache();
    }

    /**
     * Clear homepage cache when section is restored
     */
    public function restored(HomepageSection $homepageSection): void
    {
        HomepageController::clearCache();
    }

    /**
     * Clear homepage cache when section is force deleted
     */
    public function forceDeleted(HomepageSection $homepageSection): void
    {
        HomepageController::clearCache();
    }
}
