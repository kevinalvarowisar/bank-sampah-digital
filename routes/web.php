<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});
Route::middleware(['auth', 'can:manage-redemptions'])
    ->prefix('redemptions')
    ->name('redemptions.')
    ->controller(\App\Http\Controllers\RedemptionController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::patch('/{redemption}/cancel', 'cancel')->name('cancel');
    });