<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Movie\StoreRequest;
use App\Http\Requests\Movie\UpdateRequest;
use App\Models\Movie;

class MoviesController extends Controller
{
        public function index()
        {
            $movies = Movie::with('genres')->get();
            return response()->json($movies, 200);
        }
    
        /**
        * Store a newly created resource in storage.
        */
        public function store(StoreRequest $request)
        {
            $validated = $request->validated();

            $movie = Movie::create($validated);
            if (isset($validated['genres'])) {
                $movie->genres()->sync($validated['genres']);
            }
            return response()->json($movie->load('genres'), 201);
        }
    
        /**
        * Display the specified resource.
        */
        public function show(string $id)
        {
            $movie = Movie::with('genres')->findOrFail($id);
            return response()->json($movie, 200);
        }
    
        /**
        * Update the specified resource in storage.
        */
        public function update(UpdateRequest $request, string $id)
        {
            $validated = $request->validated();

            $movie = Movie::findOrFail($id);
            $movie->update($validated);
            if (isset($validated['genres'])) {
                $movie->genres()->sync($validated['genres']);
            }
            return response()->json($movie->load('genres'), 200);
        }
    
        /**
        * Remove the specified resource from storage.
        */
        public function destroy(string $id)
        {
            $movie = Movie::findOrFail($id);
            $movie->delete();
            return response()->json(['message' => 'Movie deleted successfully'], 200);
        }
}
