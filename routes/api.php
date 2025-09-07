<?php

use App\Http\Controllers\Api\AuthorController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\GenreController;
use App\Http\Controllers\Api\MemberHistoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController; 

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

/**
 * -------------------------------------------------------------------------
 * Public, Read-Only API Endpoints
 * -------------------------------------------------------------------------
 * These routes are accessible to anyone without authentication.
 */

// --- API Authentication Route ---
Route::post('/login', [AuthController::class, 'login']);


// Provides GET /api/books and GET /api/books/{book}
Route::apiResource('books', BookController::class)->only(['index', 'show']);

// Provides GET /api/authors and GET /api/authors/{author}
Route::apiResource('authors', AuthorController::class)->only(['index', 'show']);

// Provides GET /api/genres and GET /api/genres/{genre}
Route::apiResource('genres', GenreController::class)->only(['index', 'show']);


/**
 * -------------------------------------------------------------------------
 * Protected API Endpoints
 * -------------------------------------------------------------------------
 * These routes require a valid Sanctum API token to be accessed.
 */
Route::middleware('auth:sanctum')->group(function () {
    // Standard route for an authenticated user to fetch their own profile.
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Route to log out and revoke the token
    Route::post('/logout', [AuthController::class, 'logout']);

    /**
     * Provides GET /api/members/{user}/history
     * Retrieves the borrowing history for a specific member.
     * This is now protected and requires authentication.
     */
    Route::get('/members/{user}/history', MemberHistoryController::class)
        ->where('user', '[0-9]+')
        ->name('api.members.history');
});