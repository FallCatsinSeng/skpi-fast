<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MoviesModel;

class MovieController extends Controller
{
    public function index()
    {
        $movies = MoviesModel::all();
        return view('movie.movie', compact('movies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
           'title' => 'required|min:3',
           'director' => 'required|min:3',
           'yor' => 'required'
        ]);
        MoviesModel::create($validated);
        return redirect()->route('movie.index')->with('success', 'Data berhasil disimpan');
    }

    public function load_by_id(string $id)
    {
        $movies = MoviesModel::all();
        $movieDetail = MoviesModel::findOrFail($id);
        return view('movie.movie', compact('movies', 'movieDetail'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|min:3',
            'director' => 'required|min:3',
            'yor' => 'required'
        ]);
        MoviesModel::where('id', $id)->update($validated);
        return redirect()->route('movie.index')->with('success', 'Data berhasil diubah');
    }

    public function delete(string $id)
    {
        $movieDetail = MoviesModel::findOrFail($id);
        $movieDetail->delete();
        return redirect()->route('movie.index')->with('success', 'Data berhasil dihapus');
    }
}
