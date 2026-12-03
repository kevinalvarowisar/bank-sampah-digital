<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

Route::get('/petugas/laporan', function (Request $request) {
    abort_unless($request->user()->role === 'petugas', 403);

    return view('laporan-petugas');
})->middleware('auth')->name('reports.index');