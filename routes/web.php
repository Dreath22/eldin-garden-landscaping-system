<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Truly Static Pages (No database needed)
Route::view('/about', 'about')->name('about');
Route::view('/project', 'project')->name('project');

// Feature & Resource Pages (Dedicated Controllers)
Route::view('/', 'index')->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/gallery', [ProjectController::class, 'index'])->name('gallery');

// Contact Form (Viewing the page + Submitting the form)
Route::get('/contact', [ContactController::class, 'index'])->middleware(['auth', 'verified'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Authenticated Dashboard & Profile
Route::get('/dashboard', fn() => view('dashboard'))->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';