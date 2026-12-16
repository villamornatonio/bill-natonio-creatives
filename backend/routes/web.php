<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->away(
        rtrim((string) config('app.frontend_url'), '/') . '/',
    );
});

// Route::get('/temporary-run-seeder', function () {
//     // abort_unless(
//     //     hash_equals(
//     //         (string) config('app.cron_secret'),
//     //         (string) request()->query('key')
//     //     ),
//     //     403
//     // );

//     Artisan::call('db:seed', [
//         '--class' => 'DatabaseSeeder',
//         '--force' => true,
//     ]);

//     return response()->json([
//         'success' => true,
//         'output' => Artisan::output(),
//     ]);
// });
