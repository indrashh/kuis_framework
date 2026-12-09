<?php

namespace App\Http\Controllers;

use App\Models\Movie;

class HomeController extends Controller
{
    public function index() {
        $movies = Movie::latest()->get();
        return view('landing.home', compact('movies'));
    }
}
