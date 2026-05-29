<?php

use App\Http\Controllers\Api\Admin\ActivityLogController;
use App\Http\Controllers\Api\Admin\StatsController as AdminStatsController;
use App\Http\Controllers\Api\Admin\Users\DestroyController as AdminUserDestroyController;
use App\Http\Controllers\Api\Admin\Users\IndexController as AdminUserIndexController;
use App\Http\Controllers\Api\Admin\Users\StoreController as AdminUserStoreController;
use App\Http\Controllers\Api\Admin\Users\UpdateController as AdminUserUpdateController;
use App\Http\Controllers\Api\Attempt\HistoryController as AttemptHistoryController;
use App\Http\Controllers\Api\Attempt\ShowController as AttemptShowController;
use App\Http\Controllers\Api\Attempt\StartController as AttemptStartController;
use App\Http\Controllers\Api\Attempt\SubmitController as AttemptSubmitController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\Auth\ProfileController;
use App\Http\Controllers\Api\Auth\SetPasswordController;
use App\Http\Controllers\Api\Category\DestroyController as CategoryDestroyController;
use App\Http\Controllers\Api\Category\IndexController as CategoryIndexController;
use App\Http\Controllers\Api\Category\StoreController as CategoryStoreController;
use App\Http\Controllers\Api\Category\UpdateController as CategoryUpdateController;
use App\Http\Controllers\Api\Question\DestroyController as QuestionDestroyController;
use App\Http\Controllers\Api\Question\StoreController as QuestionStoreController;
use App\Http\Controllers\Api\Question\UpdateController as QuestionUpdateController;
use App\Http\Controllers\Api\Quiz\DestroyController as QuizDestroyController;
use App\Http\Controllers\Api\Quiz\IndexController as QuizIndexController;
use App\Http\Controllers\Api\Quiz\ShowController as QuizShowController;
use App\Http\Controllers\Api\Quiz\StoreController as QuizStoreController;
use App\Http\Controllers\Api\Quiz\UpdateController as QuizUpdateController;
use App\Http\Controllers\Api\Result\AllResultsController;
use App\Http\Controllers\Api\Result\QuizResultsController;
use Illuminate\Support\Facades\Route;

// Public routes — no auth required
Route::post('/login', LoginController::class);
Route::post('/set-password', SetPasswordController::class);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', LogoutController::class);
    Route::get('/profile', ProfileController::class);

    // Categories (read: all authenticated; write: admin only via FormRequest::authorize)
    Route::get('/categories', CategoryIndexController::class);
    Route::post('/categories', CategoryStoreController::class);
    Route::put('/categories/{category}', CategoryUpdateController::class);
    Route::delete('/categories/{category}', CategoryDestroyController::class);

    // Quizzes
    Route::get('/quizzes', QuizIndexController::class);
    Route::get('/quizzes/{quiz}', QuizShowController::class);
    Route::post('/quizzes', QuizStoreController::class);
    Route::put('/quizzes/{quiz}', QuizUpdateController::class);
    Route::delete('/quizzes/{quiz}', QuizDestroyController::class);

    // Questions (nested under quiz)
    Route::post('/quizzes/{quiz}/questions', QuestionStoreController::class);
    Route::put('/questions/{question}', QuestionUpdateController::class);
    Route::delete('/questions/{question}', QuestionDestroyController::class);

    // Attempts
    Route::post('/quizzes/{quiz}/start', AttemptStartController::class);
    Route::post('/attempts/{attempt}/submit', AttemptSubmitController::class);
    Route::get('/attempts/{attempt}', AttemptShowController::class);
    Route::get('/my/attempts', AttemptHistoryController::class);

    // Results
    Route::get('/quizzes/{quiz}/results', QuizResultsController::class);
    Route::get('/admin/results', AllResultsController::class);

    // Admin panel
    Route::prefix('admin')->group(function () {
        Route::get('/stats', AdminStatsController::class);
        Route::get('/logs', ActivityLogController::class);
        Route::get('/users', AdminUserIndexController::class);
        Route::post('/users', AdminUserStoreController::class);
        Route::put('/users/{user}', AdminUserUpdateController::class);
        Route::delete('/users/{user}', AdminUserDestroyController::class);
    });
});
