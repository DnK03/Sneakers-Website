<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of products with filtering.
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Text filter: "search" = user-typed query; "browse" = nav/menu links
        $textFilter = $request->filled('search')
            ? $request->search
            : ($request->filled('browse') ? $request->browse : null);

        if ($textFilter) {
            $query->where(function ($q) use ($textFilter) {
                $q->where('name', 'like', "%{$textFilter}%")
                  ->orWhere('brand', 'like', "%{$textFilter}%")
                  ->orWhere('description', 'like', "%{$textFilter}%");
            });
        }

        // Filter by category (accepts id or slug from query string only)
        $categoryFilter = $request->query('category');
        if ($categoryFilter) {
            if (is_numeric($categoryFilter)) {
                $query->where('category_id', (int) $categoryFilter);
            } else {
                $query->whereHas('category', function ($q) use ($categoryFilter) {
                    $q->where('slug', $categoryFilter);
                });
            }
        }

        // Filter by brand
        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        // Filter by price range
        if ($request->filled('min_price') && is_numeric($request->min_price)) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price') && is_numeric($request->max_price)) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter by color
        if ($request->filled('color')) {
            $query->where('color', $request->color);
        }

        $sortBy = $request->get('sort_by', 'latest');

        $representativeIds = (clone $query)
            ->reorder()
            ->selectRaw('MIN(products.id) as id')
            ->groupBy('products.name', 'products.brand', 'products.color')
            ->pluck('id');

        $listQuery = Product::with('category')->whereIn('products.id', $representativeIds);

        switch ($sortBy) {
            case 'price_low':
                $listQuery->orderBy('price', 'asc');
                break;
            case 'price_high':
                $listQuery->orderBy('price', 'desc');
                break;
            case 'name':
                $listQuery->orderBy('name', 'asc');
                break;
            default:
                $listQuery->latest();
        }

        $products = $listQuery->paginate(12)->withQueryString();
        $brands = Product::distinct()->pluck('brand');
        $colors = Product::distinct()->pluck('color');
        $categories = Category::all();

        return view('products.index', compact('products', 'brands', 'colors', 'categories'));
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        $product->load('category');

        $colorKey = fn ($item) => strtolower(trim($item->color ?? ''));

        $colorVariants = Product::where('name', $product->name)
            ->where('brand', $product->brand)
            ->inStock()
            ->orderBy('color')
            ->get()
            ->unique($colorKey)
            ->values();

        $currentColorKey = $colorKey($product);

        if (!$colorVariants->contains(fn ($item) => $colorKey($item) === $currentColorKey)) {
            $colorVariants->prepend($product);
        } else {
            $colorVariants = $colorVariants
                ->sortBy(fn ($item) => $colorKey($item) === $currentColorKey ? 0 : 1)
                ->values();
        }

        $sizeVariants = Product::where('name', $product->name)
            ->where('brand', $product->brand)
            ->where('color', $product->color)
            ->get()
            ->keyBy(fn ($item) => (string) $item->size);

        $availableSizes = $sizeVariants->keys()
            ->sortBy(fn ($size) => (float) $size)
            ->values();

        $galleryImages = [];
        for ($i = 0; $i < 6; $i++) {
            $galleryImages[] = $i === 0 ? $product->image_url : null;
        }

        $relatedIds = Product::where('category_id', $product->category_id)
            ->whereNot(function ($q) use ($product) {
                $q->where('name', $product->name)->where('brand', $product->brand);
            })
            ->inStock()
            ->selectRaw('MIN(id) as id')
            ->groupBy('name', 'brand', 'color')
            ->pluck('id');

        $relatedProducts = Product::whereIn('id', $relatedIds)
            ->inStock()
            ->take(4)
            ->get();

        return view('products.show', compact(
            'product',
            'relatedProducts',
            'colorVariants',
            'sizeVariants',
            'availableSizes',
            'galleryImages'
        ));
    }
}
