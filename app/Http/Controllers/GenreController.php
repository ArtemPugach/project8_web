<?php

namespace App\Http\Controllers;

use App\Models\Genre;

class GenreController extends Controller
{
    public function show($id)
    {
        $genre = Genre::with('books')->findOrFail($id);

        return view('library.genre_show', compact('genre'));
    }
}
