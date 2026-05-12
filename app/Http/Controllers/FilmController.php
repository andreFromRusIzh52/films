<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        $query = Film::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('original_title', 'like', "%{$search}%")
                  ->orWhere('director', 'like', "%{$search}%");
            });
        }

        if ($request->filled('genre')) {
            $query->where('genre', $request->input('genre'));
        }

        if ($request->filled('year')) {
            $year = (int) $request->input('year');
            if ($year >= 1900 && $year <= date('Y')) {
                $query->where('year', $year);
            }
        }

        if ($request->filled('sort')) {
            $sort = $request->input('sort');
            if (in_array($sort, ['rating', 'year', 'title'])) {
                if ($sort === 'rating') {
                    $query->orderByDesc('rating');
                } elseif ($sort === 'year') {
                    $query->orderByDesc('year');
                } else {
                    $query->orderBy('title');
                }
            }
        } else {
            $query->latest();
        }

        $films = $query->paginate(12);
        $genres = Film::distinct()->pluck('genre')->sort()->values();

        return view('films.index', compact('films', 'genres'));
    }

    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Войдите, чтобы добавить фильм');
        }

        return view('films.create');
    }

    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'original_title' => 'nullable|string|max:255',
            'description' => 'required|string|min:20|max:5000',
            'director' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'duration' => 'required|integer|min:1|max:600',
            'genre' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
            $validated['poster'] = $posterPath;
        }

        Film::create($validated);

        return redirect()->route('films.index')->with('success', 'Фильм успешно добавлен');
    }

    public function show(Film $film)
    {
        $film->load(['reviews.user']);
        return view('films.show', compact('film'));
    }

    public function edit(Film $film)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        return view('films.edit', compact('film'));
    }

    public function update(Request $request, Film $film)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'original_title' => 'nullable|string|max:255',
            'description' => 'required|string|min:20|max:5000',
            'director' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'duration' => 'required|integer|min:1|max:600',
            'genre' => 'required|string|max:100',
            'country' => 'required|string|max:100',
           'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480',
        ]);

        if ($request->hasFile('poster')) {
            if ($film->poster) {
                Storage::disk('public')->delete($film->poster);
            }
            $posterPath = $request->file('poster')->store('posters', 'public');
            $validated['poster'] = $posterPath;
        }

        $film->update($validated);

        return redirect()->route('films.show', $film)->with('success', 'Фильм успешно обновлен');
    }

    public function destroy(Film $film)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if ($film->poster) {
            Storage::disk('public')->delete($film->poster);
        }

        $film->delete();

        return redirect()->route('films.index')->with('success', 'Фильм успешно удален');
    }
}