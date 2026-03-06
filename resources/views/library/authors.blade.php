<style>
    body { font-family: Arial, sans-serif; background:#f6f7fb; margin:0; color:#111; }
    .wrap { max-width:900px; margin:40px auto; padding:0 16px; }
    .card { background:#fff; border:1px solid #e7e7ee; border-radius:14px; padding:18px; box-shadow:0 8px 20px rgba(0,0,0,.05); }
    .top { display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; }
    h1 { margin:0; font-size:26px; }
    .muted { color:#666; font-size:14px; }
    ul { list-style:none; padding:0; margin:0; }
    li { border-top:1px solid #f0f0f5; }
    li:first-child { border-top:0; }
    a { color:#2b59ff; text-decoration:none; }
    a:hover { text-decoration:underline; }
    .row { display:flex; justify-content:space-between; padding:12px 0; }
</style>

<div class="wrap">
    <div class="card">

        <div class="top">
            <h1>Authors</h1>
            <div class="muted">{{ count($authors) }} total</div>
        </div>

        <ul>
            @foreach($authors as $author)
                <li>
                    <div class="row">
                        <a href="/authors/{{ $author->id }}">{{ $author->name }}</a>
                        <span class="muted">ID: {{ $author->id }}</span>
                    </div>
                </li>
            @endforeach
        </ul>

    </div>
</div>
