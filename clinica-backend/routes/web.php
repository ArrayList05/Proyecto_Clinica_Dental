<?php

use App\Http\Controllers\CitaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BranchController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/csrf-token', [AuthController::class, 'csrfToken']);
Route::get('/api/session', [AuthController::class, 'sessionStatus']);
Route::post('/api/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth')->group(function () {
    Route::get('/api/user', [AuthController::class, 'user']);
    Route::post('/api/logout', [AuthController::class, 'logout']);
    Route::post('/citas', [CitaController::class, 'store']);
    Route::post('/pacientes', [PacienteController::class, 'store']);

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::get('/api/users', [UserController::class, 'index']);
        Route::post('/api/users', [UserController::class, 'store']);
        Route::get('/api/branches', [BranchController::class, 'index']);
        Route::post('/api/branches', [BranchController::class, 'store']);
    });
});
