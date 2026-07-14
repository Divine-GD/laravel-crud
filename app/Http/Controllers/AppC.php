<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppC extends Controller
{
    function index()
    {
        return view('index');
    }
}
