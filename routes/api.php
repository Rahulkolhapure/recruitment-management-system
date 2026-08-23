<?php

use App\Http\Controllers\API\CompanyController;
use App\Http\Controllers\API\CandidateController;
use App\Http\Controllers\API\JobController;
use App\Http\Controllers\API\JobApplicationController;
use App\Http\Controllers\API\InterviewController;
use App\Http\Controllers\API\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    Route::apiResource('companies', CompanyController::class);
    Route::apiResource('candidates', CandidateController::class);
    Route::apiResource('jobs', JobController::class);
    Route::apiResource('job-applications',JobApplicationController::class);
    Route::apiResource('interviews',InterviewController::class);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');