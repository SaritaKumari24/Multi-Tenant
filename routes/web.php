

 <?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TentantController;
use Illuminate\Support\Facades\Route;

foreach (config('tenancy.central_domains', []) as $domain) {
    Route::domain($domain)->group(function () {
        // Central landing page
        Route::get('/', function () {
            return view('welcome');
        });

        // Owner dashboard (central only!)
        Route::get('/dashboard', function () {
            return view('dashboard');  // resources/views/dashboard.blade.php
        })->middleware(['auth', 'verified'])->name('dashboard');

        // Central tenant management
        Route::resource('tenants', TentantController::class)
            ->middleware(['auth', 'verified']);

        // Central user profile
        Route::middleware(['auth'])->group(function () {
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        });

        // Central auth routes (Breeze/Jetstream/etc.)
        require __DIR__ . '/auth.php';
    });
}
