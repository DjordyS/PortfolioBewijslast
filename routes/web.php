<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/categories/{category}/product', function ($category) {
    return view('category_product', ['category' => $category]);
});