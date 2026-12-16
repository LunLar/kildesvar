<?php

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

require __DIR__.'/settings.php';
