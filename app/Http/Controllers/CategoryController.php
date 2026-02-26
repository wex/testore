<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Store;

class CategoryController extends Controller
{
    public function show(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        Store::category($category);

        return view('category', [
            'category'  => $category,
        ]);
    }
}
