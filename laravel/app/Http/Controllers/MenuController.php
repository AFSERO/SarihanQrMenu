<?php

namespace App\Http\Controllers;

use App\Models\Category;

class MenuController extends Controller
{
    // Show all categories with images
    public function categories()
    {
        $categories = Category::orderBy('position')->get();
        return view('menu.categories', compact('categories'));
    }

    // Show items for one category
    public function categoryItems(Category $category)
    {
        $category->load(['items' => function($query) {
            $query->where('available', true)->orderBy('position');
        }]);
        return view('menu.categoryItems', compact('category'));
    }
}
