<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminMovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::latest()->paginate(5);
        return view('admin.movie', compact('movies'));
    }
    public function create()
    {
        return view('admin.layouts.moviecreate');
    }
}
