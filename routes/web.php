<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/form', function () {
    return view('form'); // Blade template we'll create
});

Route::get('/form', [UserController::class, 'showForm']); // Updated
Route::post('/form', [UserController::class, 'store']);


Route::get('/', function () {
    return view('welcome');
});

Route::get('/users', [UserController::class, 'index']);
