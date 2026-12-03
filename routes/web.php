<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});
Route::get('/petugas/dashboard', function (\Illuminate\Http\Request $request) {
    abort_unless($request->user()->role === 'petugas', 403);

    return view('dashboard-petugas');
})->middleware('auth')->name('petugas.dashboard');