<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Statamic\Facades\Entry;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

/**
 * Custom Voting Endpoint
 *
 * Since Statamic's REST API in the free edition is read-only,
 * we need a custom endpoint to handle vote increments.
 *
 * POST /api/vote/{id}
 */
Route::post('/vote/{id}', function (string $id) {
    try {
        // Find the entry by ID
        $entry = Entry::find($id);

        if (!$entry) {
            return response()->json([
                'success' => false,
                'error' => 'Entry not found'
            ], 404);
        }

        // Get current votes count (default to 0 if not set)
        $votes = (int) $entry->get('votes', 0);

        // Increment votes
        $entry->set('votes', $votes + 1);
        $entry->save();

        // Return updated entry data
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $entry->id(),
                'votes' => $entry->get('votes'),
                'title' => $entry->get('title'),
            ]
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => 'Failed to process vote',
            'message' => config('app.debug') ? $e->getMessage() : 'Internal server error'
        ], 500);
    }
})->name('apero.vote');

/**
 * Health Check Endpoint
 *
 * Simple endpoint to verify API is working
 *
 * GET /api/health
 */
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'novu Apéro Tracker API is running',
        'timestamp' => now()->toIso8601String(),
        'edition' => 'Statamic Free (REST API)',
    ]);
})->name('api.health');
