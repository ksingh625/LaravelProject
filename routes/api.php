<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| These routes return JSON responses. No sessions/cookies.
| Accessed via /api/* prefix automatically by Laravel.
|--------------------------------------------------------------------------
*/

// Public API endpoints (no auth required for academic demo)
Route::prefix('v1')->name('api.')->group(function () {
    // GET /api/v1/incidents - list public incidents
    Route::get('/incidents', [ApiController::class, 'incidents'])->name('incidents');

    // GET /api/v1/incidents/{id} - show single incident
    Route::get('/incidents/{id}', [ApiController::class, 'showIncident'])->name('incidents.show');

    // GET /api/v1/emergency-contacts - list all emergency contacts
    Route::get('/emergency-contacts', [ApiController::class, 'emergencyContacts'])->name('emergency.contacts');

    // GET /api/v1/unsafe-zones - location aggregation
    Route::get('/unsafe-zones', [ApiController::class, 'unsafeZones'])->name('unsafe.zones');

    // GET /api/v1/stats - overall statistics
    Route::get('/stats', [ApiController::class, 'stats'])->name('stats');
});
