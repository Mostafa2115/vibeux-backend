<?php

use Illuminate\Support\Facades\Route;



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
