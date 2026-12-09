<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminMovieController extends Controller
{
    public function index(): View
    {
        $movies = Movie::latest()->get();
        return view('admin.movie', compact('movies'));
    }

    public function create(): View
    {
        return view('admin.layouts.moviecreate');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'poster'    => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'judul'     => 'required|min:5',
            'sutradara' => 'required|min:5',
            'durasi'    => 'required|date_format:H:i',
            'sinopsis'  => 'required|min:10',
        ]);

        $poster = $request->file('poster');
        $namaPoster = $poster->hashName();
        $poster->move(public_path('movieposter'), $namaPoster);

        Movie::create([
            'poster'    => $namaPoster,
            'judul'     => $request->judul,
            'sutradara' => $request->sutradara,
            'durasi'    => $request->durasi,
            'sinopsis'  => $request->sinopsis,
        ]);

        return redirect()->route('admin-movie.index')
            ->with(['success' => 'Data Berhasil ditambahkan']);
    }

    public function show(string $id): View
    {
        $movie = Movie::findOrFail($id);
        return view('admin.movieshow', compact('movie'));
    }

    public function edit(string $id): View
    {
        $movie = Movie::findOrFail($id);
        return view('admin.movieedit', compact('movie'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'judul'     => 'required|min:5',
            'sutradara' => 'required|min:5',
            'durasi'    => 'required|date_format:H:i',
            'sinopsis'  => 'required|min:10',
        ]);

        $movie = Movie::findOrFail($id);

        if ($request->hasFile('poster'))
        {
            Storage::delete(public_path('movieposter/' . $movie->poster));
            $poster = $request->file('poster');
            $poster->storeAs('movieposter', $poster->hashName());

            $movie->update([
                'poster'    => $poster->hashName(),
                'judul'     => $request->judul,
                'sutradara' => $request->sutradara,
                'durasi'    => $request->durasi,
                'sinopsis'  => $request->sinopsis,
            ]);
        }
        else {
            $movie->update([
                'judul'     => $request->judul,
                'sutradara' => $request->sutradara,
                'durasi'    => $request->durasi,
                'sinopsis'  => $request->sinopsis,
            ]);
        }
        return redirect()->route('admin-movie.index')
            ->with(['success' => 'Data Berhasil diupdate']);
    }
    public function destroy(string $id)
    {
        $movie = Movie::findOrFail($id);
        Storage::delete(public_path('movieposter/' . $movie->poster));
        $movie->delete();

        return redirect()->route('admin-movie.index')->with(['success' => 'Data Berhasil dihapus']);
    }
}
