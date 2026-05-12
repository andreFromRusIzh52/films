@extends('layouts.app')

@section('title', $film->title)

@section('content')
<div class="container" style="padding-top: 100px;">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="background: rgba(255,255,255,0.05); padding: 0.75rem 1rem; border-radius: 8px;">
            <li class="breadcrumb-item"><a href="{{ route('films.index') }}" class="text-decoration-none" style="color: var(--primary-color);">Фильмы</a></li>
            <li class="breadcrumb-item active text-white">{{ $film->title }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-lg-4">
            <div class="film-detail-poster">
                @if($film->poster)
                <img src="{{ asset('storage/' . $film->poster) }}" alt="{{ $film->title }}">
                @else
                <div class="d-flex align-items-center justify-content-center h-100" style="background: var(--card-bg);">
                    <i class="bi bi-film" style="font-size: 6rem; color: rgba(255,255,255,0.1);"></i>
                </div>
                @endif
            </div>

            @auth
            <div class="mt-4 d-grid gap-2">
                <a href="{{ route('reviews.create', $film) }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-pencil-square me-2"></i> Написать рецензию
                </a>
            </div>
            @else
            <div class="mt-4 p-3 rounded text-center" style="background: rgba(255,255,255,0.05);">
                <p class="mb-2 text-muted">Чтобы оставить рецензию, необходимо войти</p>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Войти</a>
            </div>
            @endauth
        </div>

        <div class="col-lg-8">
            <h1 class="display-5 fw-bold mb-2">{{ $film->title }}</h1>
            @if($film->original_title)
            <p class="text-muted fs-5 mb-4">{{ $film->original_title }}</p>
            @endif

            <div class="d-flex align-items-center gap-4 mb-4 flex-wrap">
                <div>
                    <span class="rating-large">{{ number_format($film->rating, 1) }}</span>
                    <div class="star-rating">
                        @for($i = 1; $i <= 10; $i++)
                            @if($i <= $film->rating)
                            <i class="bi bi-star-fill"></i>
                            @else
                            <i class="bi bi-star"></i>
                            @endif
                        @endfor
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="info-badge"><i class="bi bi-calendar3"></i> {{ $film->year }}</span>
                    <span class="info-badge"><i class="bi bi-clock"></i> {{ $film->duration }} мин</span>
                    <span class="info-badge"><i class="bi bi-tag"></i> {{ $film->genre }}</span>
                    <span class="info-badge"><i class="bi bi-globe"></i> {{ $film->country }}</span>
                </div>
            </div>

            <div class="mb-4">
                <h5 class="text-muted mb-2">Режиссер</h5>
                <p class="fs-5">{{ $film->director }}</p>
            </div>

            <div class="mb-4">
                <h5 class="text-muted mb-2">Описание</h5>
                <p style="line-height: 1.8; color: var(--text-muted);">{{ $film->description }}</p>
            </div>

            @auth
            @if(auth()->id() === 1)
            <div class="d-flex gap-2 mb-4">
                <a href="{{ route('films.edit', $film) }}" class="btn btn-outline-warning">
                    <i class="bi bi-pencil me-1"></i> Редактировать
                </a>
                <form action="{{ route('films.destroy', $film) }}" method="POST" onsubmit="return confirm('Удалить фильм?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash me-1"></i> Удалить
                    </button>
                </form>
            </div>
            @endif
            @endauth

            <hr style="border-color: rgba(255,255,255,0.1);">

            <h3 class="section-title">Рецензии ({{ $film->reviews->count() }})</h3>

            @if($film->reviews->count() > 0)
            <div class="row g-3">
                @foreach($film->reviews as $review)
                <div class="col-12">
                    <div class="review-card">
                        <div class="review-header">
                            <div class="review-author">
                                <div class="author-avatar">{{ mb_substr($review->user->name, 0, 1) }}</div>
                                <div>
                                    <div class="fw-bold">{{ $review->user->name }}</div>
                                    <small class="text-muted">{{ $review->created_at->format('d.m.Y') }}</small>
                                </div>
                            </div>
                            <div class="review-rating">
                                <i class="bi bi-star-fill me-1"></i> {{ $review->rating }}/10
                            </div>
                        </div>
                        <h4 class="review-title">{{ $review->title }}</h4>
                        <p class="review-content">{{ Str::limit($review->content, 300) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <a href="{{ route('reviews.show', [$film, $review]) }}" class="btn btn-outline-light btn-sm">
                                Читать полностью
                            </a>
                            @if(auth()->id() === $review->user_id)
                            <div class="d-flex gap-2">
                                <a href="{{ route('reviews.edit', [$film, $review]) }}" class="btn btn-outline-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('reviews.destroy', [$film, $review]) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Удалить рецензию?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5" style="background: var(--card-bg); border-radius: 12px;">
                <i class="bi bi-chat-square-text" style="font-size: 3rem; color: var(--text-muted);"></i>
                <p class="text-muted mt-3">Рецензий пока нет. Станьте первым!</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection