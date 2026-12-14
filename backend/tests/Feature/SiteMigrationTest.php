<?php

namespace Tests\Feature;

use App\Models\HomepageSetting;
use App\Models\Booking;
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

    public function test_snapshot_includes_private_bookings_and_public_pricing_tables(): void
    {
        Booking::create([
            'couple_names' => 'Alex & Jamie',
            'event_date' => '2027-01-10',
            'location' => 'Auckland',
            'total_amount' => 2500,
        ]);

        $this->artisan('site:export-snapshot', [
            '--output' => 'storage/app/site-migration/business-snapshot.json',
        ])->assertExitCode(0);

        $snapshot = json_decode(
            File::get(storage_path('app/site-migration/business-snapshot.json')),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        $this->assertArrayHasKey('bookings', $snapshot['tables']);
        $this->assertArrayHasKey('booking_payments', $snapshot['tables']);
        $this->assertArrayHasKey('pricing_packages', $snapshot['tables']);

        File::delete(storage_path('app/site-migration/business-snapshot.json'));
    }
}
