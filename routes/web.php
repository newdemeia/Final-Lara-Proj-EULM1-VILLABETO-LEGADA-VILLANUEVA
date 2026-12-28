<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventProposalController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AttendanceController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Administrator dashboard
Route::get('/admin', function () {
    return view('admin.dashboard');
})->middleware([
    'auth',
    EnsureUserIsAdmin::class,
])->name('admin.dashboard');

// Organization management — administrators only
Route::resource('organizations', OrganizationController::class)
    ->middleware(['auth', EnsureUserIsAdmin::class]);

// Member 2: Event Proposal Management — authenticated users.
Route::middleware('auth')->group(function () {
        // Member 3: Attendance Management — authenticated users.
    Route::resource('attendances', AttendanceController::class);

    Route::resource('event-proposals', EventProposalController::class)
        ->parameters(['event-proposals' => 'eventProposal'])
        ->except(['destroy']);

    Route::resource('events', EventController::class)->only(['index', 'show']);

    // Only administrators can review or delete proposals.
    Route::middleware(EnsureUserIsAdmin::class)->group(function () {
        Route::resource('events', EventController::class)->only(['edit', 'update', 'destroy']);

        Route::post(
            'event-proposals/{eventProposal}/schedule',
            [EventProposalController::class, 'schedule']
        )->name('event-proposals.schedule');

        Route::patch(
            'event-proposals/{eventProposal}/review',
            [EventProposalController::class, 'review']
        )->name('event-proposals.review');

        Route::delete(
            'event-proposals/{eventProposal}',
            [EventProposalController::class, 'destroy']
        )->name('event-proposals.destroy');
    });
});

require __DIR__.'/auth.php';
