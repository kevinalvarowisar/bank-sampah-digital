<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});
Route::get('/nasabah/dashboard', function (\Illuminate\Http\Request $request) {
    $customer = $request->user();

    abort_unless($customer->role === 'nasabah', 403);

    return view('dashboard-nasabah', [
        'customer' => $customer,
    ]);
})->middleware('auth')->name('nasabah.dashboard');