<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index'])
    ->name('home');

Route::get('/posts/{slug}', [PostController::class, 'show'])
    ->name('posts.show');

Route::prefix('en')->name('en.')->group(function () {
    Route::get('/', [PostController::class, 'index'])
        ->name('home');

    Route::get('/posts/{slug}', [PostController::class, 'show'])
        ->name('posts.show');
});
