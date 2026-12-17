<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use Tests\TestCase;

class UploadLimitTest extends TestCase
{
    public function test_livewire_temporary_uploads_allow_twenty_megabytes(): void
    {
        $this->assertContains(
            'max:20480',
            config('livewire.temporary_file_upload.rules'),
        );
    }

    public function test_livewire_temporary_upload_disk_is_configurable_after_config_cache(): void
    {
        config()->set('filesystems.livewire_temporary_upload_disk', 'supabase');

        (new AppServiceProvider($this->app))->boot();

        $this->assertSame('supabase', config('livewire.temporary_file_upload.disk'));
    }
}
