<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Api\AuthController;


/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Employee CRUD
    Route::get('/v1/employees', [EmployeeController::class, 'index']);
    Route::post('/v1/employees', [EmployeeController::class, 'store']);
    Route::get('/v1/employees/{employee}', [EmployeeController::class, 'show']);
    Route::put('/v1/employees/{employee}', [EmployeeController::class, 'update']);
    Route::delete('/v1/employees/{employee}', [EmployeeController::class, 'destroy']);

});


/*
|--------------------------------------------------------------------------
| Student Route
|--------------------------------------------------------------------------
*/

Route::get('/students', function () {
    return response()->json([
        [
            'id' => 1,
            'name' => 'Ajlexis De Guzman',
            'course' => 'BSIT'
        ],
        [
            'id' => 2,
            'name' => 'Keirht De Guzman',
            'course' => 'BSIT'
        ]
    ]);
});