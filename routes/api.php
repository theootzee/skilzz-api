<?php

use App\Http\Controllers\Api\Admin\ActivityLogController;
use App\Http\Controllers\Api\Admin\StatsController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\AttemptController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\Auth\ProfileController;
use App\Http\Controllers\Api\Auth\SetPasswordController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\QuestionController;
use App\Http\Controllers\Api\QuizController;
use App\Http\Controllers\Api\ResultController;
use Illuminate\Support\Facades\Route;

// Public
Route::post('/login',        [LoginController::class,       'login']);
Route::post('/set-password', [SetPasswordController::class, 'setPassword']);

Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [LogoutController::class, 'logout']);
    Route::get('/profile', [ProfileController::class, 'profile']);

    // Resources
    Route::apiResource('quizzes',    QuizController::class);
    Route::apiResource('categories', CategoryController::class)->except(['show']);

    // Questions — shallow nested (store under quiz, update/destroy directly by ID)
    Route::post('quizzes/{quiz}/questions', [QuestionController::class, 'store']);
    Route::put('questions/{question}',      [QuestionController::class, 'update']);
    Route::delete('questions/{question}',   [QuestionController::class, 'destroy']);

    // Attempts
    Route::post('quizzes/{quiz}/start',      [AttemptController::class, 'start']);
    Route::post('attempts/{attempt}/submit', [AttemptController::class, 'submit']);
    Route::get('attempts/{attempt}',         [AttemptController::class, 'show']);
    Route::get('my/attempts',                [AttemptController::class, 'history']);

    // Results
    Route::get('quizzes/{quiz}/results', [ResultController::class, 'quizResults']);
    Route::get('admin/results',          [ResultController::class, 'adminResults']);

    // Admin
    Route::prefix('admin')->group(function () {
        Route::get('stats', [StatsController::class,      'stats']);
        Route::get('logs',  [ActivityLogController::class, 'index']);
        Route::patch('users/{user}/block', [UserController::class, 'block']);
        Route::apiResource('users', UserController::class)->except(['show']);
    });
});
