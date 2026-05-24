<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Movie;

/*
|--------------------------------------------------------------------------
| GET → Obtener todas las películas o una por ID
|--------------------------------------------------------------------------
*/
Route::get('/movies/{id?}', function ($id = null) {

    if ($id) {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'message' => 'Película no encontrada'
            ], 404);
        }

        return response()->json($movie);
    }

    return response()->json(Movie::all());
});


/*
|--------------------------------------------------------------------------
| POST → Crear nueva película
|--------------------------------------------------------------------------
*/
Route::post('/movies', function (Request $request) {

    $movie = new Movie();
    $movie->title = $request->title;
    $movie->synopsis = $request->synopsis;
    $movie->year = $request->year;
    $movie->cover = $request->cover ?? null;

    $movie->save();

    return response()->json([
        'message' => 'Película creada correctamente',
        'data' => $movie
    ]);
});


/*
|--------------------------------------------------------------------------
| PUT → Actualizar película
|--------------------------------------------------------------------------
*/
Route::put('/movies/{id}', function (Request $request, $id) {

    $movie = Movie::find($id);

    if (!$movie) {
        return response()->json([
            'message' => 'Película no encontrada'
        ], 404);
    }

    $movie->title = $request->title;
    $movie->synopsis = $request->synopsis;
    $movie->year = $request->year;
    $movie->cover = $request->cover ?? null;

    $movie->save();

    return response()->json([
        'message' => 'Película actualizada correctamente',
        'data' => $movie
    ]);
});
/*
| DELETE → Eliminar película
*/
Route::delete('/movies/{id}', function ($id) {

    $movie = Movie::find($id);

    if (!$movie) {
        return response()->json([
            'message' => 'Película no encontrada'
        ], 404);
    }

    $movie->delete();

    return response()->json([
        'message' => 'Película eliminada correctamente'
    ]);
});