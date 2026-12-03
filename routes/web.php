<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WasteCategoryController;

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
});