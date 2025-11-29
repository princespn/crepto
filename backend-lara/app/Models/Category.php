<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'level',
        'sorting_order_level',
        'thumbnail_image',
        'icon',
        'is_featured',
        'is_top',
        'total_sale_count',
        'meta_title',
        'meta_image',
        'meta_description',
    ];

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
}
