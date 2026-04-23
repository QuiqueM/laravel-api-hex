<?php

use Illuminate\Support\Facades\Route;
use Src\Infrastructure\User\Http\Controllers\DeleteUserController;
use Src\Infrastructure\User\Http\Controllers\FindUserByIdController;
use Src\Infrastructure\User\Http\Controllers\RegisterUserController;
use Src\Infrastructure\User\Http\Controllers\UpdateUserController;

Route::post('/auth/register', RegisterUserController::class);

Route::get('/users/{id}', FindUserByIdController::class);
Route::patch('/users/{id}', UpdateUserController::class);
Route::delete('/users/{id}', DeleteUserController::class);
