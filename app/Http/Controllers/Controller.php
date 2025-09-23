<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Controller
{
    public function index()
    {
        return view('home');
    }
        public function show($category)
    {
        return view('category_product', ['category' => $category]);
    }
}

