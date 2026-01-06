<?php

use App\Http\Controllers\FriendController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/* Route::get('/dashboard', function () { */
/*     return view('dashboard'); */
/* })->middleware(['auth', 'verified'])->name('dashboard'); */

/* Route::middleware('auth')->group(function () { */
/*     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit'); */
/*     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); */
/*     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy'); */
/* }); */

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/profile/{user}', [PageController::class, 'profile'])->name('profile.show');
    Route::get('/status', [PageController::class, 'status'])->name('status');

    Route::post('/friends/{user}', [FriendController::class, 'store'])->name('friends.store');
    Route::put('/friends/{user}', [FriendController::class, 'update'])->name('friends.update');
});

require __DIR__.'/auth.php';
