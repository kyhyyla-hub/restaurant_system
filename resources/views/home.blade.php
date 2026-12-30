<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>مطعم النيل | قائمة الطعام</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/bootstrap.rtl.min.css') }}">
    <style>
        body { background-color: #f6f7f9; font-family: "Segoe UI", Tahoma, sans-serif; }
        .hero { background: linear-gradient(135deg, #1f2937, #4b5563); color: #fff; border-radius: 1rem; }
        .card { border: 0; box-shadow: 0 2px 12px rgba(0,0,0,.07); transition: transform .15s ease; }
        .card:hover { transform: translateY(-3px); }
        .price { font-weight: 700; color: #b45309; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">🍽️ مطعم النيل</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">قائمة الطعام</a></li>
                </ul>
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">لوحة التحكم</a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm mt-1">تسجيل الخروج</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">تسجيل الدخول</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">حساب جديد</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="hero p-4 p-md-5 mb-4">
            <h1 class="h2 mb-2">قائمة الطعام</h1>
            <p class="mb-0 text-white-50">كل الوجبات المتاحة عندنا، مصنّفة وبأسعارها.</p>
        </div>

        <div class="row g-4">
            @forelse ($meals as $meal)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h2 class="h5 mb-0">{{ $meal->name }}</h2>
                                <span class="badge bg-secondary">{{ $meal->category->name ?? 'بدون تصنيف' }}</span>
                            </div>
                            <p class="price mt-auto mb-0 fs-5">
                                {{ number_format($meal->price, 2) }} ج.م
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center py-5 mb-0">
                        مفيش وجبات متاحة حالياً. تابعنا قريباً.
                    </div>
                </div>
            @endforelse
        </div>
    </main>

    <footer class="container py-4 text-center text-muted small">
        مطعم النيل &copy; {{ date('Y') }}
    </footer>

    <script src="{{ asset('assets/bootstrap/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
