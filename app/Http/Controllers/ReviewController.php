<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Film $film)
    {
        $reviews = $film->reviews()->with('user')->latest()->paginate(10);
        return view('reviews.index', compact('film', 'reviews'));
    }

    public function create(Film $film)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Войдите, чтобы написать рецензию');
        }

        return view('reviews.create', compact('film'));
    }

    public function store(Request $request, Film $film)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Войдите, чтобы написать рецензию');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:50|max:5000',
            'rating' => 'required|integer|min:1|max:10',
        ]);

        $exists = Review::where('user_id', auth()->id())
                        ->where('film_id', $film->id)
                        ->exists();

        if ($exists) {
            return back()->with('error', 'Вы уже оставили рецензию на этот фильм')->withInput();
        }

        Review::create([
            'user_id' => auth()->id(),
            'film_id' => $film->id,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'rating' => $validated['rating'],
        ]);

        return redirect()->route('films.show', $film)->with('success', 'Рецензия успешно добавлена');
    }

    public function show(Film $film, Review $review)
    {
        return view('reviews.show', compact('film', 'review'));
    }

    public function edit(Film $film, Review $review)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if ($review->user_id !== auth()->id()) {
            abort(403, 'У вас нет прав на редактирование этой рецензии');
        }

        return view('reviews.edit', compact('film', 'review'));
    }

    public function update(Request $request, Film $film, Review $review)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if ($review->user_id !== auth()->id()) {
            abort(403, 'У вас нет прав на редактирование этой рецензии');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:50|max:5000',
            'rating' => 'required|integer|min:1|max:10',
        ]);

        $review->update($validated);

        return redirect()->route('reviews.show', [$film, $review])->with('success', 'Рецензия успешно обновлена');
    }

    public function destroy(Film $film, Review $review)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if ($review->user_id !== auth()->id()) {
            abort(403, 'У вас нет прав на удаление этой рецензии');
        }

        $review->delete();

        return redirect()->route('films.show', $film)->with('success', 'Рецензия успешно удалена');
    }
}