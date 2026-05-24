<h1>Películas</h1>

@foreach($movies as $movie)
    <p>{{ $movie->title }}</p>
@endforeach

<h1>{{ $movie->title }}</h1>

<p>{{ $movie->synopsis }}</p>
<p>Año: {{ $movie->year }}</p>