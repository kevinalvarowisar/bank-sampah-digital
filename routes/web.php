<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});
Route::middleware(['auth', 'can:manage-customer-accounts'])
    ->prefix('customer-accounts')
    ->name('customer-accounts.')
    ->controller(\App\Http\Controllers\CustomerAccountController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
    });