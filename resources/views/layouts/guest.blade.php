<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'دخول') | مطعم النيل</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/bootstrap.rtl.min.css') }}">
    <style>
        body { background-color: #f6f7f9; font-family: "Segoe UI", Tahoma, sans-serif; }
        .auth-card { border: 0; box-shadow: 0 4px 20px rgba(0,0,0,.08); }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-5">
                <div class="text-center mb-4">
                    <a href="{{ route('home') }}" class="text-decoration-none text-dark h4">🍽️ مطعم النيل</a>
                </div>

                <div class="card auth-card">
                    <div class="card-body p-4">
                        @yield('content')
                    </div>
                </div>

                <p class="text-center text-muted small mt-3">
                    <a href="{{ route('home') }}" class="text-decoration-none">العودة لقائمة الطعام</a>
                </p>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/bootstrap/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
