<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * الصفحة الرئيسية العامة: كل الوجبات مع التصنيفات (Eager Loading).
     */
    public function index(): View
    {
        $meals = Meal::with('category')->orderBy('name')->get();

        return view('home', compact('meals'));
    }
}
