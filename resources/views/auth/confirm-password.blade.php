@extends('layouts.guest')

@section('title', 'تأكيد كلمة المرور')

@section('content')
    <h1 class="h4 mb-3">تأكيد كلمة المرور</h1>
    <p class="text-muted small">من فضلك أكد كلمة المرور قبل المتابعة.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-3">
            <label for="password" class="form-label">كلمة المرور</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror"
                   id="password" name="password" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary w-100">تأكيد</button>
    </form>
@endsection
