<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/detail-product', function () {
    return view('detail');
});
Route::get('/cart-product', function () {
    return view('cart');
});
