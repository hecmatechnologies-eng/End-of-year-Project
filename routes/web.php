<?php

use App\Http\Controllers\AnimalActivityController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FarmActivityController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\ListingMessageController;
use App\Http\Controllers\ListingPhotoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/activities', [FarmActivityController::class, 'index'])->name('activities.index');
    Route::post('/activities', [FarmActivityController::class, 'store'])->name('activities.store');

    Route::prefix('me')->group(function () {
        Route::resource('animals', AnimalController::class);

        Route::scopeBindings()->group(function () {
            Route::resource('animals.activities', AnimalActivityController::class)
                ->only(['store', 'destroy']);
        });
    });

    Route::resource('marketplace', ListingController::class)
        ->parameters(['marketplace' => 'listing'])
        ->names('listings');

    Route::scopeBindings()->group(function () {
        Route::delete('marketplace/{listing}/photos/{photo}', [ListingPhotoController::class, 'destroy'])
            ->name('listings.photos.destroy');
    });

    Route::post('marketplace/{listing}/messages', [ListingMessageController::class, 'store'])
        ->name('listings.messages.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
