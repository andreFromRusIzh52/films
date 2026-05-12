@extends('layouts.app')

@section('title', 'Редактирование фильма')

@section('content')
<div class="container" style="padding-top: 100px;">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb" style="background: rgba(255,255,255,0.05); padding: 0.75rem 1rem; border-radius: 8px;">
            <li class="breadcrumb-item"><a href="{{ route('films.index') }}" class="text-decoration-none" style="color: var(--primary-color);">Фильмы</a></li>
            <li class="breadcrumb-item"><a href="{{ route('films.show', $film) }}" class="text-decoration-none" style="color: var(--primary-color);">{{ $film->title }}</a></li>
            <li class="breadcrumb-item active text-white">Редактирование</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="p-4 rounded" style="background: var(--card-bg); border: 1px solid rgba(255,255,255,0.1);">
                <h2 class="section-title">Редактирование фильма</h2>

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

                <form action="{{ route('films.update', $film) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Название фильма *</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $film->title) }}" maxlength="255" required>
                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Оригинальное название</label>
                            <input type="text" name="original_title" class="form-control" value="{{ old('original_title', $film->original_title) }}" maxlength="255">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Описание * (минимум 20 символов)</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" maxlength="5000" required>{{ old('description', $film->description) }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Режиссер *</label>
                            <input type="text" name="director" class="form-control @error('director') is-invalid @enderror" value="{{ old('director', $film->director) }}" maxlength="255" required>
                            @error('director')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Жанр *</label>
                            <select name="genre" class="form-select @error('genre') is-invalid @enderror" required>
                                @foreach(['Драма', 'Комедия', 'Триллер', 'Ужасы', 'Фантастика', 'Боевик', 'Мелодрама', 'Детектив', 'Приключения', 'Анимация', 'Документальный', 'Семейный'] as $g)
                                <option value="{{ $g }}" {{ old('genre', $film->genre) == $g ? 'selected' : '' }}>{{ $g }}</option>
                                @endforeach
                            </select>
                            @error('genre')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Год выпуска * (1900-{{ date('Y') }})</label>
                            <input type="number" name="year" class="form-control @error('year') is-invalid @enderror" min="1900" max="{{ date('Y') }}" value="{{ old('year', $film->year) }}" required>
                            @error('year')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Длительность (мин) * (1-600)</label>
                            <input type="number" name="duration" class="form-control @error('duration') is-invalid @enderror" min="1" max="600" value="{{ old('duration', $film->duration) }}" required>
                            @error('duration')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Страна *</label>
                            <input type="text" name="country" class="form-control @error('country') is-invalid @enderror" value="{{ old('country', $film->country) }}" maxlength="100" required>
                            @error('country')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Постер фильма</label>
                            @if($film->poster)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $film->poster) }}" alt="{{ $film->title }}" style="max-width: 150px; border-radius: 8px;">
                            </div>
                            @endif
                            <input type="file" name="poster" class="form-control @error('poster') is-invalid @enderror" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                            @error('poster')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Форматы: JPEG, PNG, GIF, WebP. Максимум 2 МБ</small>
                        </div>

                        <div class="col-12 mt-4">
                            <div class="d-flex gap-3">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-save me-2"></i> Сохранить изменения
                                </button>
                                <a href="{{ route('films.show', $film) }}" class="btn btn-outline-light btn-lg">
                                    Отмена
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection