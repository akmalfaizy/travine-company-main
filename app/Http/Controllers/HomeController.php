<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $portfolios = \App\Models\Portfolio::latest()->get();

        return view('home', compact('portfolios'));
    }
}
