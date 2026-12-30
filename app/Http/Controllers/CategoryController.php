<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * عرض كل التصنيفات مع عدد الوجبات في كل تصنيف.
     */
    public function index(): View
    {
        $categories = Category::withCount('meals')->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * حفظ تصنيف جديد.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'min:2', 'max:100', 'unique:categories,name'],
            ],
            [
                'name.required' => 'اسم التصنيف مطلوب.',
                'name.min' => 'اسم التصنيف لازم يكون حرفين على الأقل.',
                'name.max' => 'اسم التصنيف أطول من المسموح.',
                'name.unique' => 'التصنيف ده موجود بالفعل.',
            ]
        );

        Category::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'تمت إضافة التصنيف بنجاح.');
    }

    /**
     * حذف تصنيف (وتُحذف معه الوجبات المرتبطة به).
     */
    public function destroy(Category $category): RedirectResponse
    {
        $mealsCount = $category->meals()->count();

        $category->delete();

        $message = $mealsCount > 0
            ? "تم حذف التصنيف ومعاه {$mealsCount} وجبة مرتبطة بيه."
            : 'تم حذف التصنيف بنجاح.';

        return redirect()
            ->route('categories.index')
            ->with('success', $message);
    }
}
