<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Meal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MealController extends Controller
{
    /**
     * عرض كل الوجبات مع التصنيف التابع لها.
     */
    public function index(): View
    {
        $meals = Meal::with('category')->latest()->get();
        $categories = Category::orderBy('name')->get();

        return view('meals.index', compact('meals', 'categories'));
    }

    /**
     * حفظ وجبة جديدة.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
                'name' => ['required', 'string', 'min:2', 'max:120'],
                'price' => ['required', 'numeric', 'min:0', 'max:99999'],
            ],
            [
                'category_id.required' => 'لازم تختار التصنيف.',
                'category_id.exists' => 'التصنيف المختار غير موجود.',
                'name.required' => 'اسم الوجبة مطلوب.',
                'name.min' => 'اسم الوجبة لازم يكون حرفين على الأقل.',
                'name.max' => 'اسم الوجبة أطول من المسموح.',
                'price.required' => 'السعر مطلوب.',
                'price.numeric' => 'السعر لازم يكون رقم.',
                'price.min' => 'السعر مش ممكن يكون أقل من صفر.',
                'price.max' => 'السعر أكبر من المسموح.',
            ]
        );

        Meal::create($validated);

        return redirect()
            ->route('meals.index')
            ->with('success', 'تمت إضافة الوجبة بنجاح.');
    }

    /**
     * حذف وجبة.
     */
    public function destroy(Meal $meal): RedirectResponse
    {
        $meal->delete();

        return redirect()
            ->route('meals.index')
            ->with('success', 'تم حذف الوجبة بنجاح.');
    }
}
