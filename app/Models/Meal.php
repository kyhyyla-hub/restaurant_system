<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Meal extends Model
{
    use HasFactory;

    /**
     * الحقول المسموح بتعبئتها جماعياً.
     */
    protected $fillable = [
        'category_id',
        'name',
        'price',
    ];

    /**
     * الوجبة تنتمي إلى تصنيف واحد.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
