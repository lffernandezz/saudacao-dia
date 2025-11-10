<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\NotificationController;

Route::get('/notify', [NotificationController::class, 'notify']);

use App\Http\Controllers\GreetingController;

Route::get('/greet', [GreetingController::class, 'greet']);
