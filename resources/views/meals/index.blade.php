@extends('layouts.admin')

@section('title', 'الوجبات')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">الوجبات</h1>
        <span class="badge bg-secondary">{{ $meals->count() }} وجبة</span>
    </div>

    <div class="row g-4">
        {{-- فورم إضافة وجبة --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white fw-bold">إضافة وجبة جديدة</div>
                <div class="card-body">
                    @if ($categories->isEmpty())
                        <div class="alert alert-warning mb-3">
                            لازم تضيف تصنيف أول.
                            <a href="{{ route('categories.index') }}">اذهب للتصنيفات</a>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('meals.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="category_id" class="form-label">التصنيف</label>
                            <select class="form-select @error('category_id') is-invalid @enderror"
                                    id="category_id" name="category_id">
                                <option value="">اختر التصنيف</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">اسم الوجبة</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name') }}"
                                   placeholder="مثال: كفتة مشوية">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label">السعر (ج.م)</label>
                            <input type="number" step="0.01" min="0"
                                   class="form-control @error('price') is-invalid @enderror"
                                   id="price" name="price" value="{{ old('price') }}" placeholder="0.00">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">حفظ الوجبة</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- جدول الوجبات --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white fw-bold">كل الوجبات</div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>اسم الوجبة</th>
                                <th>التصنيف</th>
                                <th>السعر</th>
                                <th class="text-center">حذف</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($meals as $meal)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $meal->name }}</td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $meal->category->name ?? 'بدون تصنيف' }}
                                        </span>
                                    </td>
                                    <td>{{ number_format($meal->price, 2) }} ج.م</td>
                                    <td class="text-center">
                                        <form method="POST" action="{{ route('meals.destroy', $meal) }}"
                                              onsubmit="return confirm('هل أنت متأكد من حذف الوجبة «{{ $meal->name }}»؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">حذف</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        مفيش وجبات لسه، أضف أول وجبة من الفورم.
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
