<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page with featured products.
     */
    public function index()
    {
        $featuredIds = Product::inStock()
            ->selectRaw('MIN(id) as id')
            ->groupBy('name', 'brand', 'color')
            ->pluck('id');

        $products = Product::with('category')
            ->whereIn('id', $featuredIds)
            ->inStock()
            ->latest()
            ->take(8)
            ->get();
        
        $categories = Category::withCount('products')->get();

        return view('home', compact('products', 'categories'));
    }
}
