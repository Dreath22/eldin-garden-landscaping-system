<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ClientBookingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Truly Static Pages (No database needed)
Route::view('/about', 'about')->name('about');
Route::view('/project', 'project')->name('project');

// Feature & Resource Pages (Dedicated Controllers)
Route::get('/', function () {
    return view('welcome'); // or 'index' depending on your file name
})->name('home');

// 2. Catch /welcome, /home, and /index and redirect them to /
Route::redirect('/welcome', '/');
Route::redirect('/home', '/');
Route::redirect('/index', '/');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/gallery', [ProjectController::class, 'index'])->name('gallery');

// Contact Form (Viewing the page + Submitting the form)
Route::get('/contact', [ContactController::class, 'index'])->middleware(['auth', 'verified'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Authenticated Dashboard & Profile
Route::get('/dashboard', [ClientBookingController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');//i want to add this to this:[ClientBookingController::class, 'index']
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/bookings/{booking}/status', [ClientBookingController::class, 'updateStatus'])->name('bookings.update-status');
});

require __DIR__.'/auth.php';