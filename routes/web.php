<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\PhotoController;

// ----------------------------
// Home Page (Gallery Home)
// ----------------------------
Route::get('/', [AlbumController::class, 'index'])->name('home');

// ----------------------------
// Auth Routes
// ----------------------------
// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Login / Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ----------------------------
// Authenticated Routes
// ----------------------------
Route::middleware('auth')->group(function () {

    // ------------------------
    // Photo CRUD
    // ------------------------
    Route::resource('photos', PhotoController::class);

    // ------------------------
    // Likes & Comments
    // ------------------------
    Route::post('photos/{photo}/like', [PhotoController::class, 'like'])->name('photos.like');
    Route::post('photos/{photo}/comment', [PhotoController::class, 'comment'])->name('photos.comment');

});

// ----------------------------
// Admin-only Routes
// ----------------------------
Route::middleware(['auth'])->group(function () {
    Route::resource('albums', AlbumController::class);
});
