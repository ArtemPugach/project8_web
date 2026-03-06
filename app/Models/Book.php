<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Author;
use App\Models\Genre;

class Book extends Model
{
    protected $fillable = ['title', 'author_id'];

    //Книга належить односу автору
    public function author(){
        return $this->belongsTo(Author::class);
    }

    public function genres(){
        return $this->belongsToMany(Genre::class, 'book_genre');
    }


}
