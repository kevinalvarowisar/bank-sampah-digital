<?php

use App\Http\Controllers\RewardItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

Route::get('/reward-items', [RewardItemController::class, 'index'])
    ->name('reward-items.index');

Route::middleware(['auth', 'can:manage-reward-items'])->group(function () {
    Route::get('/reward-items/create', [RewardItemController::class, 'create'])
        ->name('reward-items.create');

    Route::post('/reward-items', [RewardItemController::class, 'store'])
        ->name('reward-items.store');

    Route::get('/reward-items/{rewardItem}/edit', [RewardItemController::class, 'edit'])
        ->name('reward-items.edit');

    Route::patch('/reward-items/{rewardItem}', [RewardItemController::class, 'update'])
        ->name('reward-items.update');

    Route::patch('/reward-items/{rewardItem}/archive', [RewardItemController::class, 'archive'])
        ->name('reward-items.archive');
});