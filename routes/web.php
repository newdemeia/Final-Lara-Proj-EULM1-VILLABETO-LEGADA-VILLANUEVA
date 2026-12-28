
<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventProposalController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OfficerAccountController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureUserCanUseWorkspace;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Authenticated dashboard.
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Profile management.
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Administrator dashboard and organization management.
Route::middleware(['auth', EnsureUserIsAdmin::class])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('organizations', OrganizationController::class);

    Route::get('officer-accounts', [OfficerAccountController::class, 'index'])
        ->name('officer-accounts.index');

    Route::patch('officer-accounts/{user}', [OfficerAccountController::class, 'update'])
        ->name('officer-accounts.update');

    // Proposal review and scheduling are administrator-only.
    Route::patch(
        'event-proposals/{eventProposal}/review',
        [EventProposalController::class, 'review']
    )->name('event-proposals.review');

    Route::post(
        'event-proposals/{eventProposal}/schedule',
        [EventProposalController::class, 'schedule']
    )->name('event-proposals.schedule');

    Route::delete(
        'event-proposals/{eventProposal}',
        [EventProposalController::class, 'destroy']
    )->name('event-proposals.destroy');

    // Administrators can manage existing events.
    Route::resource('events', EventController::class)
        ->only(['edit', 'update', 'destroy']);
});

// Organization workspace: members, proposals, events, and attendance.
Route::middleware(['auth', EnsureUserCanUseWorkspace::class])->group(function () {
    Route::resource('members', MemberController::class)
        ->only(['index', 'store', 'destroy']);

    Route::resource('attendances', AttendanceController::class);

    Route::resource('event-proposals', EventProposalController::class)
        ->parameters(['event-proposals' => 'eventProposal'])
        ->except(['destroy']);

    Route::resource('events', EventController::class)
        ->only(['index', 'show']);
});

// Breeze authentication routes.
require __DIR__.'/auth.php';
