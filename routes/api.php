<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\UxStageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UxToolController;


/*
|--------------------------------------------------------------------------
| Public Routes (No Auth Required)
|--------------------------------------------------------------------------
*/

// test route
Route::get('test', function () {
    return response()->json([
        'status' => true,
        'message' => 'API is working!'
    ]);
});

// Authentication

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);




Route::middleware('auth:sanctum')->group(function () {

    // Logout
    Route::post('logout', [AuthController::class, 'logout']);

    // Profile
    Route::get('profile', [UserController::class, 'profile']);
    Route::delete('profile', [UserController::class, 'deleteProfile']);

    // Users CRUD
    Route::apiResource('users', UserController::class);

    // Projects CRUD
    Route::apiResource('projects', ProjectController::class);
    Route::get('projects/search', [ProjectController::class, 'search']);

    // Project-specific relations
    Route::get('projects/{project}/surveys', [ProjectController::class, 'surveys']);
    Route::get('projects/{project}/ux-stages', [ProjectController::class, 'uxStages']);

    // Surveys CRUD
    Route::apiResource('surveys', SurveyController::class);

    // UX Stages CRUD
    Route::apiResource('ux-stages', UxStageController::class);

    // UX Tools CRUD
    Route::apiResource('ux-tools', UxToolController::class);

    Route::post('ux-stages/{stage}/tools', [UxToolController::class, 'storeForStage']);
    Route::get('ux-stages/{stage}/tools', [UxToolController::class, 'indexByStage']);
    Route::post('ux-tools/{tool}/delete', [UxToolController::class, 'destroy']);
});
