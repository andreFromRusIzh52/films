@extends('layouts.app')

@section('title', $review->title)

@section('content')
<div class="container" style="padding-top: 100px;">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="background: rgba(255,255,255,0.05); padding: 0.75rem 1rem; border-radius: 8px;">
            <li class="breadcrumb-item"><a href="{{ route('films.index') }}" class="text-decoration-none" style="color: var(--primary-color);">Фильмы</a></li>
            <li class="breadcrumb-item"><a href="{{ route('films.show', $film) }}" class="text-decoration-none" style="color: var(--primary-color);">{{ $film->title }}</a></li>
            <li class="breadcrumb-item active text-white">Рецензия</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="film-card">
                <div class="film-poster" style="height: 350px;">
                    @if($film->poster)
                    <img src="{{ asset('storage/' . $film->poster) }}" alt="{{ $film->title }}">
                    @else
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <i class="bi bi-film" style="font-size: 4rem; color: rgba(255,255,255,0.2);"></i>
                    </div>
                    @endif
                </div>
                <div class="film-info">
                    <h4 class="film-title">{{ $film->title }}</h4>
                    <div class="film-meta">
                        <span><i class="bi bi-calendar3"></i> {{ $film->year }}</span>
                        <span><i class="bi bi-tag"></i> {{ $film->genre }}</span>
                    </div>
                    <a href="{{ route('films.show', $film) }}" class="btn btn-outline-light btn-sm mt-3 w-100">
                        <i class="bi bi-info-circle me-1"></i> О фильме
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="p-4 rounded" style="background: var(--card-bg); border: 1px solid rgba(255,255,255,0.1);">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="review-author">
                        <div class="author-avatar" style="width: 60px; height: 60px; font-size: 1.5rem;">{{ mb_substr($review->user->name, 0, 1) }}</div>
                        <div>
                            <div class="fw-bold fs-5">{{ $review->user->name }}</div>
                            <small class="text-muted">{{ $review->created_at->format('d.m.Y в H:i') }}</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="review-rating fs-4">
                            <i class="bi bi-star-fill me-1"></i> {{ $review->rating }}/10
                        </div>
                        <div class="star-rating mt-1">
                            @for($i = 1; $i <= 10; $i++)
                                @if($i <= $review->rating)
                                <i class="bi bi-star-fill"></i>
                                @else
                                <i class="bi bi-star"></i>
                                @endif
                            @endfor
                        </div>
                    </div>
                </div>

                <h2 class="mb-4" style="font-size: 1.8rem;">{{ $review->title }}</h2>

                <div style="line-height: 1.9; font-size: 1.1rem; color: var(--text-muted);">
                    {!! nl2br(e($review->content)) !!}
                </div>

                @if(auth()->id() === $review->user_id)
                <hr style="border-color: rgba(255,255,255,0.1);" class="my-4">
                <div class="d-flex gap-2">
                    <a href="{{ route('reviews.edit', [$film, $review]) }}" class="btn btn-outline-warning">
                        <i class="bi bi-pencil me-1"></i> Редактировать
                    </a>
                    <form action="{{ route('reviews.destroy', [$film, $review]) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Удалить рецензию?')">
                            <i class="bi bi-trash me-1"></i> Удалить
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection