<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Middleware\RoleRedirect;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Regular User Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Builder Dashboard
    Route::get('/builder/dashboard', function () {
        // You would create a new view for this
        return view('builder.dashboard'); 
    })->name('builder.dashboard');

    // Admin Dashboard
    Route::get('/admin/dashboard', function () {
        // And another new view for this
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

Route::middleware(['auth', 'is.builder'])->group(function () {
    Route::resource('properties', PropertyController::class);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', RoleRedirect::class])->name('dashboard');

require __DIR__.'/auth.php';
