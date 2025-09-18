<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/product', function () {
    return view('product.home');
});

Route::get('/home', function () {
    return view('product.home');
})->name('home');

Route::get('/product', function () {
    return view('product.product');
})->name('product');

Route::get('/about', function () {
    return view('product.about');
})->name('about');

Route::get('/contact', function () {
    return view('product.contact');
})->name('contact');

