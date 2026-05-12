@extends('layouts.app')

@section('title', 'Написание рецензии')

@section('content')
<div class="container" style="padding-top: 100px;">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="background: rgba(255,255,255,0.05); padding: 0.75rem 1rem; border-radius: 8px;">
            <li class="breadcrumb-item"><a href="{{ route('films.index') }}" class="text-decoration-none" style="color: var(--primary-color);">Фильмы</a></li>
            <li class="breadcrumb-item"><a href="{{ route('films.show', $film) }}" class="text-decoration-none" style="color: var(--primary-color);">{{ $film->title }}</a></li>
            <li class="breadcrumb-item active text-white">Новая рецензия</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="p-4 rounded" style="background: var(--card-bg); border: 1px solid rgba(255,255,255,0.1);">
                <div class="d-flex align-items-center gap-3 mb-4">
                    @if($film->poster)
                    <img src="{{ asset('storage/' . $film->poster) }}" alt="{{ $film->title }}" style="width: 80px; height: 120px; object-fit: cover; border-radius: 8px;">
                    @endif
                    <div>
                        <h2 class="mb-1">{{ $film->title }}</h2>
                        <p class="text-muted mb-0">{{ $film->year }} • {{ $film->director }}</p>
                    </div>
                </div>

                <h3 class="section-title">Написать рецензию</h3>

                @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Исправьте следующие ошибки:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('reviews.store', $film) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Заголовок рецензии *</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" maxlength="255" placeholder="Краткое содержание вашего отзыва" required>
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ваша оценка * (от 1 до 10)</label>
                        <div class="d-flex align-items-center gap-2">
                            <select name="rating" class="form-select @error('rating') is-invalid @enderror" style="width: auto;" required>
                                @for($i = 10; $i >= 1; $i--)
                                <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                            <span class="text-muted">из 10</span>
                        </div>
                        @error('rating')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Текст рецензии * (минимум 50, максимум 5000 символов)</label>
                        <textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="10" maxlength="5000" placeholder="Поделитесь своими впечатлениями о фильме..." required>{{ old('content') }}</textarea>
                        @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Минимум 50 символов</small>
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-send me-2"></i> Опубликовать рецензию
                        </button>
                        <a href="{{ route('films.show', $film) }}" class="btn btn-outline-light btn-lg">
                            Отмена
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection