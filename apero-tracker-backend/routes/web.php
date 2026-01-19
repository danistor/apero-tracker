<?php

use Illuminate\Support\Facades\Route;
use Statamic\Facades\User;
use Statamic\Facades\Entry;

Route::get('/', function () {
    return view('welcome');
});

// Temporary setup route - DELETE AFTER FIRST USE!
Route::get('/setup-admin', function () {
    // Check if admin already exists
    $existingAdmin = User::query()->where('email', 'admin@apero-tracker.com')->first();

    if ($existingAdmin) {
        return response()->json([
            'message' => 'Admin user already exists!',
            'email' => 'admin@apero-tracker.com',
            'note' => 'Access Statamic CP at /cp',
            'warning' => 'DELETE /setup-admin route from routes/web.php after use!'
        ]);
    }

    // Create admin user
    $user = User::make()
        ->email('admin@apero-tracker.com')
        ->password('ChangeThisPassword123!')
        ->makeSuper();

    $user->save();

    // Seed data if no entries exist
    $entryCount = Entry::whereCollection('apero_suggestions')->count();

    if ($entryCount === 0) {
        Artisan::call('db:seed', ['--class' => 'AperoSeeder']);
        $entryCount = Entry::whereCollection('apero_suggestions')->count();
    }

    return response()->json([
        'success' => true,
        'message' => 'Admin user created successfully!',
        'email' => 'admin@apero-tracker.com',
        'password' => 'ChangeThisPassword123!',
        'cp_url' => url('/cp'),
        'entries_seeded' => $entryCount,
        'next_steps' => [
            '1. Go to /cp and login with credentials above',
            '2. Change your password immediately!',
            '3. DELETE THIS ROUTE from routes/web.php for security',
        ]
    ]);
});
