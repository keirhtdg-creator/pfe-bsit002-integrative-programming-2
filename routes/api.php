<?php

use Illuminate\Support\Facades\Route;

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