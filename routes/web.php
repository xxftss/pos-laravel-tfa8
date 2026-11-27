<?php
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('home'))->name('dashboard');

    // A single resource registration per directory provides all seven actions.
    Route::resource('customers', CustomerController::class);
    Route::resource('users', UserController::class);

    Route::get('/avatars/{filename}', AvatarController::class)
        ->where('filename', '[a-f0-9-]{36}\.png')->name('avatars.show');
});

// Populated with the official Breeze Blade auth routes by tools/setup.php.
if (file_exists(__DIR__.'/auth.php')) { require __DIR__.'/auth.php'; }
