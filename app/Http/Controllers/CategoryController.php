<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Show products for a category (redirects to the products listing with filter).
     */
    public function show(Category $category)
    {
        return redirect()->route('products.index', [
            'category' => $category->slug,
        ]);
    }
}
