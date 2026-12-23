<?php

use App\Http\Controllers\GuestbookController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index'])
    ->name('home');

Route::get('/posts/{slug}', [PostController::class, 'show'])
    ->name('posts.show');

Route::get('/guestbook', [GuestbookController::class, 'index'])
    ->name('guestbook.index');

Route::post('/guestbook', [GuestbookController::class, 'store'])
    ->middleware('throttle:guestbook')
    ->name('guestbook.store');

Route::prefix('en')->name('en.')->group(function () {
    Route::get('/', [PostController::class, 'index'])
        ->name('home');

    Route::get('/posts/{slug}', [PostController::class, 'show'])
        ->name('posts.show');

    Route::get('/guestbook', [GuestbookController::class, 'index'])
        ->name('guestbook.index');

    Route::post('/guestbook', [GuestbookController::class, 'store'])
        ->middleware('throttle:guestbook')
        ->name('guestbook.store');
});
