@extends('layouts.guest')

@section('title', 'تأكيد البريد')

@section('content')
    <h1 class="h4 mb-3">تأكيد البريد الإلكتروني</h1>
    <p class="text-muted small">
        بعتنالك رابط تأكيد على بريدك. لو مش لاقيه، ممكن نبعت واحد تاني.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">
            تم إرسال رابط تأكيد جديد على بريدك الإلكتروني.
        </div>
    @endif

    <div class="d-flex gap-2">
        <form method="POST" action="{{ route('verification.send') }}" class="flex-grow-1">
            @csrf
            <button type="submit" class="btn btn-primary w-100">إعادة إرسال الرابط</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary">تسجيل الخروج</button>
        </form>
    </div>
@endsection
