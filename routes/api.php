<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;

Route::get('/v1/employees', [EmployeeController::class, 'index']);
Route::post('/v1/employees', [EmployeeController::class, 'store']);
Route::get('/v1/employees/{employee}', [EmployeeController::class, 'show']);
Route::put('/v1/employees/{employee}', [EmployeeController::class, 'update']);
Route::delete('/v1/employees/{employee}', [EmployeeController::class, 'destroy']);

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