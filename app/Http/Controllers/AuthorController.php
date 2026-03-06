<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    //Список всіх авторів
    public function index(){
        $authors = Author::all();

        return view('library.authors', compact('authors'));
    }
    //Один автор і книги
    public function show($id){
        $author = Author::with('books')->findOrFail($id);

        return view('library.author_show', compact('author'));

    }
}
