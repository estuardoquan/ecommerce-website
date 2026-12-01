<?php

use App\Http\Controllers\Auth\AuthenticatedApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

Route::post('/logout', [AuthenticatedApiController::class, 'destroy'])
    ->middleware('auth:api')
    ->name('api.logout');
