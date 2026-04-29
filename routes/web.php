<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KendaraanController;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/users', function () {
    return view('users.index');
});



Route::get('/transaksi', function () {
    return view('transaksi.index');
});

Route::get('/pembayaran', function () {
    return view('pembayaran.index');
});


Route::resource('kendaraan', KendaraanController::class);