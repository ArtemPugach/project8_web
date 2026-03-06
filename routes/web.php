<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use Illuminate\Support\Facades\Route;
//Всі автори
Route::get('/authors', [AuthorController::class, 'index']);
//Автор + його книги
Route::get('/authors/{id}', [AuthorController::class, 'show']);
//Книга + її автор і жанри
Route::get('/books/{id}', [BookController::class, 'show']);
//Жанри + книги з таким жанром
Route::get('/genres/{id}', [GenreController::class, 'show']);
