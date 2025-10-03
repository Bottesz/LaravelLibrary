<?php

use App\Models\User;
use App\Http\Controllers\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route :: get('/users', [UserController::class, 'index']);
Route :: get('/users/{id}', [UserController::class, 'show']);
Route :: post('/users', [UserController::class, 'store']);
Route :: put('/users/{id}', [UserController::class, 'update']);
Route :: put('/users/{id}', [UserController::class, 'destroy']);








Route :: get('/books', [BookController::class, 'index']);
Route :: get('/books/{id}', [BookController::class, 'show']);
Route :: post('/books', [BookController::class, 'store']);
Route :: put('/books/{id}', [BookController::class, 'update']);
Route :: put('/books/{id}', [BookController::class, 'destroy']);