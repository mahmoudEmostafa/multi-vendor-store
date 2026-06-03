<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'parent_id',
        'status',
    ];
    public function products() {
        return $this->hasMany(Product::class);

    }
    public function parent() {
        return $this->belongsTo(Category::class, 'parent_id', 'id');
    }
    public function children() {
        return $this->hasMany(Category::class, 'parent_id', 'id');
    }


    public function scopeFilter($query, $filters)
{
    // 1. تحديد الجدول الأساسي لعمود الاسم لمنع التعارض مع جدول الأب
    if (isset($filters['search'])) {
        $query->where('categories.name', 'like', '%' . $filters['search'] . '%');
    }

    // 2. تحديد الجدول الأساسي لعمود الحالة أيضاً لتأمين الاستعلام بالكامل
    if (isset($filters['status'])) {
        $query->where('categories.status', $filters['status']);
    }
}

    public static function rules() {
        return [
             'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'parent_id' => 'nullable|exists:categories,id',
            'status' => 'required|in:active,archived',
            function ($attribute,$value,$fails) {
                if (strtolower($value)=='laravel') {
                    $fails('this value is forrbiden');
                }

            },
        ];
    }


}
