<?php

use App\Http\Controllers\DeviceController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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
    
    Route::resource('devices', DeviceController::class);
    Route::get('/monitor', [DeviceController::class, 'monitor'])->name('devices.monitor');
    Route::post('/devices/{device}/regenerate-key', [DeviceController::class, 'regenerateApiKey'])->name('devices.regenerate-key');
});

require __DIR__.'/auth.php';
