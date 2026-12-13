<?php

namespace Tests\Feature;

use App\Models\HomepageSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class SiteMigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_site_snapshot_can_be_exported_and_imported(): void
    {
        HomepageSetting::create([
            'key' => 'website_name',
            'value' => 'Snapshot Test',
            'type' => 'string',
        ]);

        $this->artisan('site:export-snapshot', [
            '--output' => 'storage/app/site-migration/test-snapshot.json',
        ])->assertExitCode(0);

        HomepageSetting::query()->delete();

        $this->artisan('site:import-snapshot', [
            'file' => 'storage/app/site-migration/test-snapshot.json',
            '--replace' => true,
        ])->assertExitCode(0);

        $this->assertDatabaseHas('homepage_settings', [
            'key' => 'website_name',
            'value' => '"Snapshot Test"',
        ]);

        File::delete(storage_path('app/site-migration/test-snapshot.json'));
    }
}
