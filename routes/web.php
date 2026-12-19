<?php

use App\Http\Controllers\DocumentController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

Route::get('/hei', function () {
    return Inertia::render('Hei', [
        'brukere' => User::select('id', 'name', 'email')->get(),
    ]);
})->middleware('auth');

Route::resource('documents', DocumentController::class)
    ->only(['index', 'create', 'store'])
    ->middleware('auth');

require __DIR__.'/settings.php';
