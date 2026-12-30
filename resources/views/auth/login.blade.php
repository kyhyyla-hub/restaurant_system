@extends('layouts.guest')

@section('title', 'تسجيل الدخول')

@section('content')
    <h1 class="h4 mb-3">تسجيل الدخول</h1>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror"
                   id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">كلمة المرور</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror"
                   id="password" name="password" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
            <label class="form-check-label" for="remember_me">افتكرني</label>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            @if (Route::has('password.request'))
                <a class="small text-decoration-none" href="{{ route('password.request') }}">نسيت كلمة المرور؟</a>
            @endif
            <button type="submit" class="btn btn-primary px-4">دخول</button>
        </div>
    </form>

    <hr class="my-4">

    <p class="mb-0 text-center small">
        معندكش حساب؟
        <a href="{{ route('register') }}" class="text-decoration-none">سجّل حساب جديد</a>
    </p>
@endsection
