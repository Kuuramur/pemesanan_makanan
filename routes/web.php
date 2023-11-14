<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/kasir/menu_kasir', function () {
    return view('menu_kasir');
});
Route::get('/kasir/menu_pesanan', function () {
    return view('menu_pesanan');
});

Route::get('pelanggan/menu_utama', function () {
    return view('menu_utama');
});
