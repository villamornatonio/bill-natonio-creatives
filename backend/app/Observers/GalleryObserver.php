<?php

namespace App\Observers;

use App\Http\Controllers\Api\HomepageController;

class GalleryObserver
{
    public function saved(object $model): void
    {
        HomepageController::clearCache();
    }

    public function deleted(object $model): void
    {
        HomepageController::clearCache();
    }
}
