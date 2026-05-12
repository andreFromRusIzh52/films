@extends('layouts.app')

@section('title', 'Каталог фильмов')

@section('content')
<div class="hero" style="min-height: 35vh; padding-top: 100px;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1>Откройте мир кино</h1>
                <p>Читайте рецензии, делитесь мнением и находите лучшие фильмы для просмотра</p>
            </div>
            <div class="col-lg-4 text-end d-none d-lg-block">
                <i class="bi bi-film" style="font-size: 8rem; color: var(--primary-color); opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</div>

<div class="container" style="padding-top: 2rem;">
    <div class="filter-section">
        <form method="GET" action="{{ route('films.index') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Поиск</label>
                    <input type="text" name="search" class="form-control" placeholder="Название или режиссер..." value="{{ request('search') }}" maxlength="255">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Жанр</label>
                    <select name="genre" class="form-select">
                        <option value="">Все жанры</option>
                        @foreach($genres as $genre)
                        <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>{{ $genre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Год</label>
                    <input type="number" name="year" class="form-control" placeholder="Любой" min="1900" max="{{ date('Y') }}" value="{{ request('year') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Сортировка</label>
                    <select name="sort" class="form-select">
                        <option value="">По дате</option>
                        <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>По рейтингу</option>
                        <option value="year" {{ request('sort') == 'year' ? 'selected' : '' }}>По году</option>
                        <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>По названию</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel me-1"></i> Применить
                    </button>
                </div>
            </div>
        </form>
    </div>

    <h2 class="section-title">Каталог фильмов</h2>

    @if($films->count() > 0)
    <div class="row g-4">
        @foreach($films as $film)
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('films.show', $film) }}" class="text-decoration-none">
                <div class="film-card">
                    <div class="film-poster">
                        @if($film->poster)
                        <img src="{{ asset('storage/' . $film->poster) }}" alt="{{ $film->title }}">
                        @else
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <i class="bi bi-film" style="font-size: 4rem; color: rgba(255,255,255,0.2);"></i>
                        </div>
                        @endif
                        <span class="film-rating">
                            <i class="bi bi-star-fill"></i> {{ number_format($film->rating, 1) }}
                        </span>
                        <span class="film-genre">{{ $film->genre }}</span>
                    </div>
                    <div class="film-info">
                        <h3 class="film-title">{{ $film->title }}</h3>
                        <div class="film-meta">
                            <span><i class="bi bi-calendar3"></i> {{ $film->year }}</span>
                            <span><i class="bi bi-clock"></i> {{ $film->duration }} мин</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $films->appends(request()->query())->links() }}
    </div>
    @else
    <div class="empty-state">
        <i class="bi bi-film"></i>
        <h3>Фильмы не найдены</h3>
        <p class="text-muted">Попробуйте изменить параметры поиска</p>
        @auth
        <a href="{{ route('films.create') }}" class="btn btn-primary mt-3">
            <i class="bi bi-plus-lg me-1"></i> Добавить первый фильм
        </a>
        @endauth
    </div>
    @endif
</div>
@endsection