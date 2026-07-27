<?php

use App\Http\Controllers\API\CompanyController;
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

    Route::post('/companies', [CompanyController::class, 'store']);

    Route::get('/companies', [CompanyController::class, 'index']);

    Route::get('/companies/{company}', [CompanyController::class, 'show']);

    Route::put('/companies/{company}', [CompanyController::class, 'update']);

    Route::delete('/companies/{company}', [CompanyController::class, 'destroy']);

});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');