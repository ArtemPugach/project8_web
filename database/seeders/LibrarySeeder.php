<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;

class LibrarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Автори
        $king = Author::create(['name' => 'Stephen King']);
        $rowling = Author::create(['name' => 'J.K. Rowling']);
        $tolkien = Author::create(['name' => 'J.R.R. Tolkien']);

        //Жанри
        $fantasy = Genre::create(['name' => 'Fantasy']);
        $horror = Genre::create(['name' => 'Horror']);
        $adventure = Genre::create(['name' => 'Adventure']);
        $mystery = Genre::create(['name' => 'Mystery']);
        $drama = Genre::create(['name' => 'Drama']);

        //Книги
        $it = Book::create([
            'title' => 'IT',
            'author_id' => $king->id,
        ]);
        $shining = Book::create([
            'title' => 'The Shining',
            'author_id' => $king->id,
        ]);

        $hp1 = Book::create([
            'title' => 'Harry Potter and the Philosopher\'s Stone',
            'author_id' => $rowling->id,
        ]);

        $lotr = Book::create([
            'title' => 'The Lord of the Rings',
            'author_id' => $tolkien->id,
        ]);

        $hobbit = Book::create([
            'title' => 'The Hobbit',
            'author_id' => $tolkien->id,
        ]);

        $it->genres()->attach([$horror->id, $mystery->id]);
        $shining->genres()->attach([$horror->id, $drama->id]);
        $hp1->genres()->attach([$fantasy->id, $adventure->id]);
        $lotr->genres()->attach([$fantasy->id, $adventure->id]);
        $hobbit->genres()->attach([$fantasy->id, $adventure->id]);

    }
}
