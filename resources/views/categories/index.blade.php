@extends('layouts.admin')

@section('title', 'التصنيفات')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">تصنيفات الطعام</h1>
        <span class="badge bg-secondary">{{ $categories->count() }} تصنيف</span>
    </div>

    <div class="row g-4">
        {{-- فورم إضافة تصنيف --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white fw-bold">إضافة تصنيف جديد</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('categories.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">اسم التصنيف</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name') }}"
                                   placeholder="مثال: مشويات">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100">حفظ التصنيف</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- جدول التصنيفات --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white fw-bold">كل التصنيفات</div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>اسم التصنيف</th>
                                <th>عدد الوجبات</th>
                                <th>تاريخ الإضافة</th>
                                <th class="text-center">حذف</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $category->name }}</td>
                                    <td>
                                        <a href="{{ route('meals.index') }}" class="text-decoration-none">
                                            {{ $category->meals_count }}
                                        </a>
                                    </td>
                                    <td>{{ $category->created_at->format('Y-m-d') }}</td>
                                    <td class="text-center">
                                        <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                              onsubmit="return confirm('هل أنت متأكد من حذف التصنيف «{{ $category->name }}»؟ سيتم حذف كل الوجبات المرتبطة به.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">حذف</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        مفيش تصنيفات لسه، ابدأ بإضافة تصنيف من الفورم.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
