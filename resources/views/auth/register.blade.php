@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div class="container" style="padding-top: 120px; min-height: 80vh;">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="p-5 rounded" style="background: var(--card-bg); border: 1px solid rgba(255,255,255,0.1);">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Регистрация</h2>
                    <p class="text-muted">Создайте аккаунт для написания рецензий</p>
                </div>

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

                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Имя * (2-100 символов)</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);">
                                <i class="bi bi-person"></i>
                            </span>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" maxlength="100" minlength="2" required>
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" maxlength="255" required>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Пароль * (минимум 6 символов)</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" maxlength="255" minlength="6" required>
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Подтверждение пароля</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" name="password_confirmation" class="form-control" maxlength="255" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-lg mb-3">
                        <i class="bi bi-person-plus me-2"></i> Зарегистрироваться
                    </button>

                    <p class="text-center text-muted mb-0">
                        Уже есть аккаунт? <a href="{{ route('login') }}" style="color: var(--primary-color);">Войти</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection