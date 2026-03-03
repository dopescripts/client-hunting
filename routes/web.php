<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // dashboard
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // geo resources
    Route::resource('countries', App\Http\Controllers\CountryController::class);
    Route::post('countries/{country}/toggle', [App\Http\Controllers\CountryController::class, 'toggleCompletion'])->name('countries.toggle');

    Route::resource('cities', App\Http\Controllers\CityController::class);
    Route::post('cities/{city}/toggle', [App\Http\Controllers\CityController::class, 'toggleCompletion'])->name('cities.toggle');

    Route::resource('towns', App\Http\Controllers\TownController::class);
    Route::post('towns/{town}/toggle', [App\Http\Controllers\TownController::class, 'toggleCompletion'])->name('towns.toggle');
});

require __DIR__.'/auth.php';
