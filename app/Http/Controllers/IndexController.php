<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class IndexController extends Controller
{
    public function index()
    {
        return view('index', ['title' => 'dashboard']);
    }
    public function contact()
    {
        return view('contact', ['title' => 'contact']);
    }
    public function aboute()

    {
        return view('aboute', ['title' => 'about']);
    }
}
