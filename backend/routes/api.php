<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;


Route::post("/auth/register",[AuthController::class,"register"])->middleware("guest:api");
Route::post('/auth/login', [AuthController::class, 'login'])->middleware("guest:api");

Route::middleware('auth:api')->prefix("/auth")->group(function () {
    Route::get('/verify', [AuthController::class, 'verify']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
