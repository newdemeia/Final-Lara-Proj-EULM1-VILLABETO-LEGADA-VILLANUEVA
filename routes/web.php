
<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ProfileController;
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

require __DIR__.'/auth.php';
