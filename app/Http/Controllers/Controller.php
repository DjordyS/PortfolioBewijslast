<?php

namespace App\Http\Controller;

use Illuminate\Http\Request;

abstract class Controller
{
{
    public function index()
    {
        return view('home');
    }
}

}
