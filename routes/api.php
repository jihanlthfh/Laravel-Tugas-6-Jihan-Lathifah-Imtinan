<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\AuthorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Resource Books
Route::apiResource('/books', BookController::class);

// Resource Genres
Route::apiResource('/genres', GenreController::class);

// Resource Authors
Route::apiResource('/authors', AuthorController::class);