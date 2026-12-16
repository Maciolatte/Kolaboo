<?php

use App\Http\Controllers\Api\MatchingController;
use App\Http\Controllers\Api\ProjectFavoriteController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [UserController::class, 'show']);

    Route::get('/roles/recommendations', [MatchingController::class, 'roles']);
    Route::get('/projects/{project:slug}/matches', [MatchingController::class, 'team']);
    Route::post('/projects/{project:slug}/favorite', [ProjectFavoriteController::class, 'toggle']);
});
