<?php

use Illuminate\Support\Facades\Route;
use Statamic\Facades\User;
use Statamic\Facades\Entry;
use Illuminate\Support\Facades\Artisan;

Route::get('/', function () {
    return view('welcome');
});

// Emergency cache clear route - use if site shows 500 errors
Route::get('/clear-cache', function () {
    try {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');

        return response()->json([
            'success' => true,
            'message' => 'All caches cleared successfully!',
            'cleared' => ['cache', 'config', 'routes', 'views']
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Cache clear failed',
            'message' => $e->getMessage()
        ], 500);
    }
});

// Setup route for initial deployment - creates admin user and seeds data
Route::get('/setup-admin', function () {
    try {
        // Check if admin already exists
        $existingAdmin = User::query()->where('email', 'admin@apero-tracker.com')->first();

        if ($existingAdmin) {
            return response()->json([
                'message' => 'Admin user already exists!',
                'email' => 'admin@apero-tracker.com',
                'cp_url' => url('/cp'),
                'note' => 'Login at /cp with your password'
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
            Artisan::call('db:seed', ['--class' => 'AperoSeeder', '--force' => true]);
            $entryCount = Entry::whereCollection('apero_suggestions')->count();
        }

        return response()->json([
            'success' => true,
            'message' => 'Admin user created successfully!',
            'email' => 'admin@apero-tracker.com',
            'password' => 'ChangeThisPassword123!',
            'cp_url' => url('/cp'),
            'entries_seeded' => $entryCount,
            'instructions' => [
                '1. Go to /cp and login',
                '2. Change your password immediately',
                '3. View entries: Collections > Apero Suggestions'
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Setup failed',
            'message' => $e->getMessage(),
            'trace' => config('app.debug') ? $e->getTraceAsString() : 'Enable APP_DEBUG for details'
        ], 500);
    }
});
