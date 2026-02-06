<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PmController;
use App\Http\Controllers\DevController;
use App\Http\Middleware\RoleMiddleware;

//auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//project manager
Route::middleware(['auth', RoleMiddleware::class . ':pm'])
    ->prefix('pm')
    ->group(function () {

        Route::get('/dashboard', [PmController::class, 'dashboard'])
            ->name('pm.dashboard');

        Route::get('/tasks/create', [PmController::class, 'create'])
            ->name('pm.tasks.create');

        Route::post('/tasks', [PmController::class, 'store'])
            ->name('pm.tasks.store');
    });

//dev
Route::middleware(['auth', RoleMiddleware::class . ':dev'])
    ->prefix('dev')
    ->group(function () {

        Route::get('/dashboard', [DevController::class, 'dashboard'])
            ->name('dev.dashboard');
    });
