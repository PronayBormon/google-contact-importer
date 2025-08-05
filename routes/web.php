<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\GoogleContactController;

// Route::get('/auth/google', [GoogleContactController::class, 'redirectToGoogle'])->name('google.redirect');
// Route::get('/auth/google/callback', [GoogleContactController::class, 'handleGoogleCallback'])->name('google.callback');

// Optional: contact list page
Route::get('/contacts', function () {
    $contacts = \App\Models\Contact::all();
    return view('contacts.index', compact('contacts'));
})->name('contacts.index');


Route::get('/google/redirect', [GoogleContactController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/google/callback', [GoogleContactController::class, 'handleGoogleCallback'])->name('google.callback');

// Route::get('/google/auth', [GoogleContactsController::class, 'redirectToGoogle'])->name('google.redirect');
// Route::get('/google/callback', [GoogleContactsController::class, 'handleGoogleCallback'])->name('google.callback');

