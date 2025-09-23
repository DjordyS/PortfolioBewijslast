<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function contact()
    {
        return view('contact');
    }

    public function aboutUs()
    {
        return view('aboutus');
    }

    public function ourTeam()
    {
        return view('ourteam');
    }
}
