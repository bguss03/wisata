<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\WisataController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::group(['prefix' => 'api'], function () {
    // api-crud
    Route::get('wisata', [WisataController::class, 'showAll']);
    Route::get('wisata/{id}', [WisataController::class, 'showOne']);
    Route::post('wisata', [WisataController::class, 'create']);
    Route::delete('wisata/{id}', [WisataController::class, 'delete']);
    Route::put('wisata/{id}', [WisataController::class, 'update']);

    // jwt-auth
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('user-profile', [AuthController::class, 'me']);
});
