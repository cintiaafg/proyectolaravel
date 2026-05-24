<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Movie;

Route::get('/movies/{id?}', function ($id = null) {

    if ($id) {
        $movie = Movie::findOrFail($id); // buscar por ID
        return view('movie', compact('movie'));
    }

    $movies = Movie::all(); // traer todas
    return view('movies', compact('movies'));
});

Route::post('/movies', function (Request $request) {

    $movie = new Movie();
    $movie->title = $request->title;
    $movie->synopsis = $request->synopsis;
    $movie->year = $request->year;
    

    $movie->save();

    return response()->json([
        'message' => 'Película creada correctamente',
        'data' => $movie
    ]);
});
Route::get('/', function () {
    return view('welcome');
});


