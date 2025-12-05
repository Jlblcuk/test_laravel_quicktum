<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', [TaskController::class, 'index']);
Route::get('/show_js', [TaskController::class, 'showJS']);
Route::post('/check', [TaskController::class, 'check']);
