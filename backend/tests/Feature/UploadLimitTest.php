<?php

namespace Tests\Feature;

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
}
