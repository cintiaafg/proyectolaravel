<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Película</title>
</head>
<body>

<h1>🎬 Detalle de la Película</h1>

<h2>{{ $movie->title }}</h2>

<p><strong>Sinopsis:</strong> {{ $movie->synopsis }}</p>

<p><strong>Año:</strong> {{ $movie->year }}</p>

<a href="/movies">⬅ Volver al catálogo</a>


</body>
</html>