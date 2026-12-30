<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Meal;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * بيانات تجريبية واقعية: تصنيفات ووجبات وحساب أدمن.
     */
    public function run(): void
    {
        // حساب الأدمن الجاهز
        User::updateOrCreate(
            ['email' => 'admin@restaurant.test'],
            [
                'name' => 'مدير المطعم',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $menu = [
            'مشويات' => [
                ['كفتة مشوية', 145.00],
                ['شيش طاووق', 165.00],
                ['ريش ضاني', 285.00],
                ['فراخ مشوية نصف', 175.00],
            ],
            'مقبلات' => [
                ['بابا غنوج', 45.00],
                ['طاجن بامية', 65.00],
                ['سلطة خضراء', 35.00],
                ['ممبار', 90.00],
            ],
            'وجبات رئيسية' => [
                ['ملوخية بالفراخ', 120.00],
                ['كشري', 60.00],
                ['فتة باللحمة', 155.00],
                ['محشي ورق عنب', 110.00],
            ],
            'ساندوتشات' => [
                ['ساندوتش حواوشي', 55.00],
                ['ساندوتش كبدة', 50.00],
                ['ساندوتش شاورما فراخ', 75.00],
            ],
            'مشروبات' => [
                ['عصير مانجو', 40.00],
                ['عصير قصب', 20.00],
                ['شاي بالنعناع', 15.00],
                ['قهوة تركي', 25.00],
            ],
            'حلويات' => [
                ['أم علي', 55.00],
                ['بسبوسة', 40.00],
                ['كنافة بالمكسرات', 70.00],
                ['رز بلبن', 35.00],
            ],
        ];

        foreach ($menu as $categoryName => $meals) {
            $category = Category::firstOrCreate(['name' => $categoryName]);

            foreach ($meals as [$mealName, $price]) {
                Meal::firstOrCreate(
                    ['name' => $mealName, 'category_id' => $category->id],
                    ['price' => $price]
                );
            }
        }
    }
}
