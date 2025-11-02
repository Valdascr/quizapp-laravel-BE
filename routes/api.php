<?php

use App\Http\Controllers\Api\QuestionController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\QuizResultController;
use App\Http\Controllers\Api\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::post('/', [UserController::class, 'store']);
    Route::get('/{id}', [UserController::class, 'show']);
    Route::put('/{id}', [UserController::class, 'update']);
    Route::delete('/{id}', [UserController::class, 'destroy']);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return response()->json($request->user());
});

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{category}/questions', [CategoryController::class, 'GetQuestionsByCategory']);

Route::post('/register',[LoginController::class, 'register']);
Route::post('/login', [LoginController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [LoginController::class, 'logout']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/results', [QuizResultController::class, 'store']);
    Route::get('/results', [QuizResultController::class, 'index']);
});

// Ready for the future, but not currently activated

// Route::prefix('questions')->group(function () {
//     Route::get('/', [QuestionController::class, 'index']);
//     Route::post('/', [QuestionController::class, 'store']);
//     Route::get('/{id}', [QuestionController::class, 'show']);
//     Route::put('/{id}', [QuestionController::class, 'update']);
//     Route::delete('/{id}', [QuestionController::class, 'destroy']);
// });

