@extends('layouts.guest')

@section('title', 'نسيت كلمة المرور')

@section('content')
    <h1 class="h4 mb-3">نسيت كلمة المرور؟</h1>
    <p class="text-muted small">
        اكتب بريدك الإلكتروني وهنبعتلك رابط لإعادة تعيين كلمة المرور.
    </p>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror"
                   id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary w-100">إرسال رابط إعادة التعيين</button>
    </form>
@endsection
