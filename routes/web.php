<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Route Groups are used to apply middleware and prefix routes.
| Named routes allow us to use route() helper in Blade templates.
|--------------------------------------------------------------------------
*/

// ─── Public Routes ───────────────────────────────────────────────────────────

Route::get('/', function () {
    // Admins go straight to admin panel
    if (auth()->check() && auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    $stats = [
        'reports'  => \App\Models\Incident::count(),
        'resolved' => \App\Models\Incident::where('status', 'resolved')->count(),
        'users'    => \App\Models\User::where('role', 'student')->count(),
    ];
    return view('welcome', compact('stats'));
})->name('home');

// Language switcher route
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'hi'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

// ─── Authentication Routes (Guest only) ──────────────────────────────────────

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Logout (any authenticated user)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Authenticated Student Routes ─────────────────────────────────────────────

Route::middleware('auth')->group(function () {
    // Student Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Incident CRUD - Resource Controller (generates index, create, store, show, edit, update, destroy)
    Route::resource('incidents', IncidentController::class);

    // Unsafe Zones monitoring
    Route::get('/unsafe-zones', [DashboardController::class, 'unsafeZones'])->name('unsafe.zones');

    // Emergency Contacts
    Route::get('/emergency-contacts', [DashboardController::class, 'emergencyContacts'])->name('emergency.contacts');
});

// ─── Admin Routes (auth + admin middleware) ────────────────────────────────────

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

    // Manage Users
    Route::get('/users', [DashboardController::class, 'manageUsers'])->name('users');
    Route::delete('/users/{id}', [DashboardController::class, 'deleteUser'])->name('users.delete');

    // Update incident status (admin only action)
    Route::patch('/incidents/{incident}/status', [IncidentController::class, 'updateStatus'])->name('incidents.status');
});
