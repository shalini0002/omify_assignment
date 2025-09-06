<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Fallback for health
Route::get('/up', function () {
    return response()->json(['status' => 'ok']);
});
