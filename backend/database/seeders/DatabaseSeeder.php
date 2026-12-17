<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(HomepageSeeder::class);

        $email = (string) (config('app.initial_admin.email') ?: getenv('INITIAL_ADMIN_EMAIL'));
        $password = (string) (config('app.initial_admin.password') ?: getenv('INITIAL_ADMIN_PASSWORD'));

        if ($email !== '' && $password !== '') {
            User::updateOrCreate(
                ['email' => strtolower($email)],
                [
                    'name' => (string) (config('app.initial_admin.name') ?: getenv('INITIAL_ADMIN_NAME') ?: 'Admin'),
                    'password' => Hash::make($password),
                    'email_verified_at' => now(),
                ],
            );
        }
    }
}
