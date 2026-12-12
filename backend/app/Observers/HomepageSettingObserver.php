<?php

namespace App\Observers;

use App\Http\Controllers\Api\HomepageController;
use App\Models\HomepageSetting;

class HomepageSettingObserver
{
    public function saved(HomepageSetting $homepageSetting): void
    {
        HomepageController::clearCache();
    }

    public function deleted(HomepageSetting $homepageSetting): void
    {
        HomepageController::clearCache();
    }

    public function restored(HomepageSetting $homepageSetting): void
    {
        HomepageController::clearCache();
    }

    public function forceDeleted(HomepageSetting $homepageSetting): void
    {
        HomepageController::clearCache();
    }
}
