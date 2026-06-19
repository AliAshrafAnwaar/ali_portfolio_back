<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\FontController;
use App\Http\Controllers\Api\V1\HobbyController;
use App\Http\Controllers\Api\V1\MessageController;
use App\Http\Controllers\Api\V1\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:60,1')->prefix('v1')->group(function () {
    // Full portfolio
    Route::get('/portfolio', [PortfolioController::class, 'index']);

    // Individual sections
    Route::get('/profile', [PortfolioController::class, 'profile']);
    Route::get('/skills', [PortfolioController::class, 'skills']);
    Route::get('/projects', [PortfolioController::class, 'projects']);
    Route::get('/experience', [PortfolioController::class, 'experience']);

    // Hobbies
    Route::get('/hobbies', [HobbyController::class, 'index']);
    Route::get('/hobbies/{slug}', [HobbyController::class, 'show']);

    // Fonts
    Route::get('/fonts', [FontController::class, 'index']);
    Route::get('/fonts/body', [FontController::class, 'bodyFonts']);
    Route::get('/fonts/heading', [FontController::class, 'headingFonts']);

    // Translations
    Route::get('/messages/{locale}', MessageController::class);
});
