@extends('layouts.admin')

@section('title', 'لوحة التحكم')

@section('content')
    <h1 class="h3 mb-4">لوحة التحكم</h1>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted small mb-1">التصنيفات</div>
                    <div class="display-6">{{ \App\Models\Category::count() }}</div>
                    <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-primary mt-3">إدارة التصنيفات</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted small mb-1">الوجبات</div>
                    <div class="display-6">{{ \App\Models\Meal::count() }}</div>
                    <a href="{{ route('meals.index') }}" class="btn btn-sm btn-outline-primary mt-3">إدارة الوجبات</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted small mb-1">الموقع العام</div>
                    <div class="display-6">🌐</div>
                    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-primary mt-3">افتح قائمة الطعام</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 class="h5">أهلاً {{ auth()->user()->name }}</h2>
            <p class="mb-0 text-muted">
                من هنا تقدر تدير تصنيفات الطعام والوجبات، وكل تعديل بيظهر فوراً على الصفحة الرئيسية.
            </p>
        </div>
    </div>
@endsection
