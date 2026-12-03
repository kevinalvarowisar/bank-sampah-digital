<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});
Route::get('/reward-items', [\App\Http\Controllers\RewardItemController::class, 'index'])
    ->name('reward-items.index');
Route::middleware(['auth', 'can:manage-reward-items'])->group(function () {
    Route::get('/reward-items/create', [\App\Http\Controllers\RewardItemController::class, 'create'])
        ->name('reward-items.create');

    Route::post('/reward-items', [\App\Http\Controllers\RewardItemController::class, 'store'])
        ->name('reward-items.store');
});    