<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JopController extends Controller
{
    public function index()
    {
        return view('jop.index');
    }
    
}
