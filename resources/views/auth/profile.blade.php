@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
<div class="container" style="padding-top: 100px;">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="p-4 rounded text-center" style="background: var(--card-bg); border: 1px solid rgba(255,255,255,0.1);">
                <div class="author-avatar mx-auto mb-3" style="width: 100px; height: 100px; font-size: 2.5rem;">
                    {{ mb_substr($user->name, 0, 1) }}
                </div>
                <h3 class="fw-bold">{{ $user->name }}</h3>
                <p class="text-muted">{{ $user->email }}</p>
                <div class="d-flex justify-content-center gap-4 mt-4">
                    <div class="text-center">
                        <div class="fs-3 fw-bold" style="color: var(--accent-color);">{{ $reviews->total() }}</div>
                        <small class="text-muted">Рецензий</small>
                    </div>
                </div>
            </div>

            <div class="mt-4 p-4 rounded" style="background: var(--card-bg); border: 1px solid rgba(255,255,255,0.1);">
                <h5 class="mb-3">Информация</h5>
                <p class="text-muted mb-2">
                    <i class="bi bi-calendar3 me-2"></i>
                    Дата регистрации: {{ $user->created_at->format('d.m.Y') }}
                </p>
            </div>
        </div>

        <div class="col-lg-8">
            <h3 class="section-title">Мои рецензии</h3>

            @if($reviews->count() > 0)
            <div class="row g-3">
                @foreach($reviews as $review)
                <div class="col-12">
                    <div class="review-card">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex gap-3">
                                @if($review->film->poster)
                                <img src="{{ asset('storage/' . $review->film->poster) }}" alt="{{ $review->film->title }}" style="width: 60px; height: 90px; object-fit: cover; border-radius: 6px;">
                                @endif
                                <div>
                                    <a href="{{ route('films.show', $review->film) }}" class="text-decoration-none">
                                        <h5 class="mb-1" style="color: var(--text-light);">{{ $review->film->title }}</h5>
                                    </a>
                                    <p class="text-muted mb-2 small">{{ $review->film->year }} • {{ $review->film->genre }}</p>
                                </div>
                            </div>
                            <div class="review-rating">
                                <i class="bi bi-star-fill me-1"></i> {{ $review->rating }}/10
                            </div>
                        </div>
                        <h6 class="mt-2">{{ $review->title }}</h6>
                        <p class="review-content">{{ Str::limit($review->content, 200) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <small class="text-muted">{{ $review->created_at->format('d.m.Y') }}</small>
                            <div class="d-flex gap-2">
                                <a href="{{ route('reviews.show', [$review->film, $review]) }}" class="btn btn-outline-light btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('reviews.edit', [$review->film, $review]) }}" class="btn btn-outline-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $reviews->links() }}
            </div>
            @else
            <div class="text-center py-5" style="background: var(--card-bg); border-radius: 12px;">
                <i class="bi bi-chat-square-text" style="font-size: 3rem; color: var(--text-muted);"></i>
                <p class="text-muted mt-3">Вы еще не написали ни одной рецензии</p>
                <a href="{{ route('films.index') }}" class="btn btn-primary mt-2">
                    <i class="bi bi-film me-1"></i> Перейти к фильмам
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection