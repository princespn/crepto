<?php 

use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\User\UserController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\API\ProductsController;





Route::post('/v1/register', [AuthController::class, 'register']);
Route::post('/v1/login', [AuthController::class, 'login']);
Route::get('/v1/users', [UserController::class, 'index']);
Route::get('/v1/category', [CategoryController::class, 'index']);
Route::get('/v1/products/{slug?}', [ProductsController::class, 'index']);



Route::middleware('auth:sanctum')->group(function () {

    
    Route::get('/v1/users/{id}', [UserController::class, 'show']);
    Route::put('/v1/users/{id}', [UserController::class, 'update']);
    Route::delete('/v1/users/{id}', [UserController::class, 'destroy']);

});
