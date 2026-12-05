<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\WasteCategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->middleware(['guest', 'throttle:5,1']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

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