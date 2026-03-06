<style>
    body { font-family: Arial, sans-serif; background:#f6f7fb; margin:0; color:#111; }
    .wrap { max-width:900px; margin:40px auto; padding:0 16px; }
    .card { background:#fff; border:1px solid #e7e7ee; border-radius:14px; padding:18px; box-shadow:0 8px 20px rgba(0,0,0,.05); }
</style>

<div class="wrap">
    <div class="card">

        <h1>{{ $book->title }}</h1>

        <p>
            Author:
            <a href="/authors/{{ $book->author->id }}">
                {{ $book->author->name }}
            </a>
        </p>

        <h2>Genres</h2>

        @foreach($book->genres as $genre)
            <p>
                <a href="/genres/{{ $genre->id }}">
                    {{ $genre->name }}
                </a>
            </p>
        @endforeach

        <a href="/authors/{{ $book->author->id }}">Back</a>

    </div>
</div>
