<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ModuleController;
use App\Http\Controllers\Api\QuizController;
use App\Http\Controllers\Api\WebhookController;

/*
|--------------------------------------------------------------------------
| API Routes — Skill2Future
|--------------------------------------------------------------------------
*/

// ─── Authentification (publique) ──────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login',    [AuthController::class, 'login']);
});

// ─── Routes protégées (Sanctum) ───────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me',      [AuthController::class, 'me']);

    // Dashboard
    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

    // Modules
    Route::apiResource('modules', ModuleController::class);
    Route::post('/modules/{module}/enroll', [ModuleController::class, 'enroll']);
    Route::get('/my-modules', [ModuleController::class, 'myModules']);

    // Quiz
    Route::apiResource('quizzes', QuizController::class);
    Route::post('/quizzes/{quiz}/submit', [QuizController::class, 'submit']);
    Route::get('/quizzes/{quiz}/results', [QuizController::class, 'results']);
});

// ─── Webhooks n8n (signature HMAC) ────────────────────────────────────────────
Route::prefix('webhooks')->middleware('webhook.verify')->group(function () {
    Route::post('/quiz-completed',  [WebhookController::class, 'quizCompleted']);
    Route::post('/module-enrolled', [WebhookController::class, 'moduleEnrolled']);
});
