<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Middleware\RoleCheckMiddleware;
use App\Http\Controllers\Api\Employee\LeaveController;
use App\Http\Controllers\Api\Admin\LeaveController as AdminLeaveController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::middleware(['auth:sanctum', RoleCheckMiddleware::class. ':employee'])->group(function(){
    Route::post('/leaves', [LeaveController::class, 'store'] );
});

Route::middleware(['auth:sanctum', RoleCheckMiddleware::class. ':admin'])->group(function(){
    Route::get('/leaves', [AdminLeaveController::class, 'list']);
    Route::post('/leaves/{leave}/manage', [AdminLeaveController::class, 'manage']);
});
