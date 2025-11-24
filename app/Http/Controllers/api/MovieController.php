<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MovieController extends Controller
{
    private $path;
    
    public function __construct()
    {
        $this->path = storage_path('app/data/movies.json');
    }
    
    private function getData()
    {
        if (!file_exists($this->path)) {
            return [];
        }
        $json = file_get_contents($this->path);
        return json_decode($json, true) ?? [];
    }

    public function index()
    {
        return response()->json($this->getData());
    }

 public function show($id)
    {
        $movies = $this->getData();
        $movie = collect($movies)->firstWhere('id', $id);

        if (!$movie) {
            return response()->json(['message' => 'Movie not found'], 404);
        }

        return response()->json($movie);
    }

    public function store(Request $request)
    {
        $movies = $this->getData();

        $newMovie = [
            'id' => Str::uuid()->toString(),
            'title' => $request->title,
            'year' => (int) $request->year,
            'director' => $request->director,
            'duration' => (int) $request->duration,
            'poster' => $request->poster,
            'genre' => $request->genre ?? [],
            'rate' => (float) $request->rate,
        ];

        $movies[] = $newMovie;
        $this->saveData($movies);

        return response()->json($newMovie, 201);
    }


        public function update(Request $request, $id)
    {
        $movies = $this->getData();
        $index = collect($movies)->search(fn($m) => $m['id'] === $id);

        if ($index === false) {
            return response()->json(['message' => 'Movie not found'], 404);
        }

        // Actualizar solo los campos enviados
        $movies[$index] = array_merge($movies[$index], $request->only([
            'title', 'year', 'director', 'duration', 'poster', 'genre', 'rate'
        ]));

        $this->saveData($movies);

        return response()->json($movies[$index]);
    }

     private function saveData($data)
    {
        file_put_contents($this->path, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function destroy($id)
    {
        $movies = $this->getData();
        $filtered = array_filter($movies, fn($m) => $m['id'] !== $id);

        if (count($filtered) === count($movies)) {
            return response()->json(['message' => 'Movie not found'], 404);
        }

        $this->saveData(array_values($filtered));

        return response()->json(['message' => 'Deleted successfully']);
    }

    
}
