@extends('layouts.app')

@section('title', 'Редактирование рецензии')

@section('content')
<div class="container" style="padding-top: 100px;">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="background: rgba(255,255,255,0.05); padding: 0.75rem 1rem; border-radius: 8px;">
            <li class="breadcrumb-item"><a href="{{ route('films.index') }}" class="text-decoration-none" style="color: var(--primary-color);">Фильмы</a></li>
            <li class="breadcrumb-item"><a href="{{ route('films.show', $film) }}" class="text-decoration-none" style="color: var(--primary-color);">{{ $film->title }}</a></li>
            <li class="breadcrumb-item active text-white">Редактирование рецензии</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="p-4 rounded" style="background: var(--card-bg); border: 1px solid rgba(255,255,255,0.1);">
                <h2 class="section-title">Редактирование рецензии</h2>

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

                <form action="{{ route('reviews.update', [$film, $review]) }}" method="POST">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Заголовок рецензии *</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $review->title) }}" maxlength="255" required>
                        @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ваша оценка * (от 1 до 10)</label>
                        <div class="d-flex align-items-center gap-2">
                            <select name="rating" class="form-select @error('rating') is-invalid @enderror" style="width: auto;" required>
                                @for($i = 10; $i >= 1; $i--)
                                <option value="{{ $i }}" {{ old('rating', $review->rating) == $i ? 'selected' : '' }}>{{ $i }}</option>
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
                        <textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="10" maxlength="5000" required>{{ old('content', $review->content) }}</textarea>
                        @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save me-2"></i> Сохранить изменения
                        </button>
                        <a href="{{ route('reviews.show', [$film, $review]) }}" class="btn btn-outline-light btn-lg">
                            Отмена
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection