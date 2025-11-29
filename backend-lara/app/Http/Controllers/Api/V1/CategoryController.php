<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::select(
            'id',
            'name',
            'slug',
            'parent_id',
            'level',
            'thumbnail_image',
            'icon',
            'is_featured',
            'is_top'
        )->orderBy('sorting_order_level', 'asc')
         ->get();

        
        $tree = $this->buildTree($categories);

        return response()->json($tree);
    }

    private function buildTree($categories, $parentId = null)
    {
        $branch = [];

        foreach ($categories as $category) {
            if ($category->parent_id == $parentId) {

                // Recursively find children
                $children = $this->buildTree($categories, $category->id);

                $category->children = $children ?: [];

                $branch[] = $category;
            }
        }

        return $branch;
    }
}
