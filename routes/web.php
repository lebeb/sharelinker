<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FileAccessController;
use App\Http\Controllers\Admin\DocumentController;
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
});

Route::middleware(['auth'])->group(function () {
    Route::get('/file/{document}', [FileAccessController::class, 'show'])->name('file.show');
    Route::post('/file/{document}/send', [FileAccessController::class, 'send'])->name('file.send');
});


Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    Route::resource('documents', DocumentController::class);
});


require __DIR__.'/auth.php';
