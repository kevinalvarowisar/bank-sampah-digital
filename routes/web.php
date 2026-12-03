<?php

use App\Http\Controllers\WasteCategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/waste-categories', [WasteCategoryController::class, 'index'])
    ->name('waste-categories.index');

Route::middleware(['auth', 'can:manage-waste-categories'])->group(function () {
    Route::get('/waste-categories/create', [WasteCategoryController::class, 'create'])
        ->name('waste-categories.create');

    Route::post('/waste-categories', [WasteCategoryController::class, 'store'])
        ->name('waste-categories.store');

    Route::get('/waste-categories/{wasteCategory}/edit', [WasteCategoryController::class, 'edit'])
        ->name('waste-categories.edit');

    Route::patch('/waste-categories/{wasteCategory}', [WasteCategoryController::class, 'update'])
        ->name('waste-categories.update');

    Route::patch('/waste-categories/{wasteCategory}/archive', [WasteCategoryController::class, 'archive'])
        ->name('waste-categories.archive');
});