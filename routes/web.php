<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CustomerAccountController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\RedemptionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RewardItemController;
use App\Http\Controllers\WasteCategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->middleware(['guest', 'throttle:5,1']);

Route::get('/dashboard', function (Request $request) {
    return match ($request->user()->role) {
        'petugas' => redirect()->route('petugas.dashboard'),
        'nasabah' => redirect()->route('nasabah.dashboard'),
        default => view('dashboard'),
    };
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

Route::middleware(['auth', 'can:manage-customer-accounts'])
    ->prefix('customer-accounts')
    ->name('customer-accounts.')
    ->controller(CustomerAccountController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
    });

Route::get('/petugas/dashboard', function (Request $request) {
    abort_unless($request->user()->role === 'petugas', 403);

    return view('dashboard-petugas');
})->middleware('auth')->name('petugas.dashboard');

Route::get('/nasabah/dashboard', function (Request $request) {
    $customer = $request->user();

    abort_unless($customer->role === 'nasabah', 403);

    return view('dashboard-nasabah', [
        'customer' => $customer,
    ]);
})->middleware('auth')->name('nasabah.dashboard');

Route::get('/petugas/laporan', [ReportController::class, 'index'])
    ->middleware('auth')
    ->name('reports.index');

Route::middleware(['auth', 'can:manage-redemptions'])
    ->prefix('redemptions')
    ->name('redemptions.')
    ->controller(RedemptionController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::patch('/{redemption}/cancel', 'cancel')->name('cancel');
    });

Route::middleware(['auth', 'can:manage-deposits'])
    ->prefix('deposits')
    ->name('deposits.')
    ->controller(DepositController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::patch('/{deposit}/cancel', 'cancel')->name('cancel');
    });