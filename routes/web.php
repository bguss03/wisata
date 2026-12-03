<?php

use App\Http\Controllers\WisataController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::group(['prefix' => 'api'], function () {
    Route::get('wisata', [WisataController::class, 'showAll']);
    Route::get('wisata/{id}', [WisataController::class, 'showOne']);
    Route::post('wisata', [WisataController::class, 'create']);
    Route::delete('wisata/{id}', [WisataController::class, 'delete']);
    Route::put('wisata/{id}', [WisataController::class, 'update']);
});

