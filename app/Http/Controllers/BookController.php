<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    //Одна книга + автор і жанр
    public function show($id){
        $book = Book::with('author', 'genres')->findOrFail($id);
        return view('library.book_show', compact('book'));
    }
}
