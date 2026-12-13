<?php

namespace Tests\Feature;

use App\Models\HomepageSection;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InitialDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_initial_data_seed_is_idempotent_and_can_create_admin(): void
    {
        putenv('INITIAL_ADMIN_NAME=Production Admin');
        putenv('INITIAL_ADMIN_EMAIL=admin@example.com');
        putenv('INITIAL_ADMIN_PASSWORD=CorrectHorseBatteryStaple!');

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::query()->where('email', 'admin@example.com')->count());
        $this->assertTrue(Hash::check(
            'CorrectHorseBatteryStaple!',
            User::query()->where('email', 'admin@example.com')->value('password'),
        ));
        $this->assertGreaterThanOrEqual(7, HomepageSection::count());

        putenv('INITIAL_ADMIN_NAME');
        putenv('INITIAL_ADMIN_EMAIL');
        putenv('INITIAL_ADMIN_PASSWORD');
    }

    public function test_initial_data_seed_does_not_create_admin_without_credentials(): void
    {
        putenv('INITIAL_ADMIN_EMAIL');
        putenv('INITIAL_ADMIN_PASSWORD');

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(0, User::count());
    }
}
