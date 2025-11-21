<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RsvpController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [EventController::class, 'dashboard'])->name('dashboard');
    Route::resource('events', EventController::class)->except(['show']);

    // RSVPs management (organizer only)
    Route::get('/events/{event}/rsvps', [RsvpController::class, 'index'])
        ->name('events.rsvps.index');

    Route::patch('/rsvps/{rsvp}/check-in', [RsvpController::class, 'checkIn'])
        ->name('rsvps.check-in');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/e/{slug}', [EventController::class, 'publicShow'])->name('events.public.show');
Route::post('/e/{slug}/rsvp', [RsvpController::class, 'storePublic'])->name('events.public.rsvp');

require __DIR__.'/auth.php';
