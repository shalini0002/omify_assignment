<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AttendeeController;

// Laravel automatically prefixes API routes with /api
Route::post('/events', [EventController::class, 'store']);
Route::get('/events', [EventController::class, 'index']);
Route::post('/events/{event}/register', [RegistrationController::class, 'store']);
Route::get('/events/{event}/attendees', [AttendeeController::class, 'index']);


