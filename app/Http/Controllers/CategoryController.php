<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Manual;

class CategoryController extends Controller
{
    // Alle categorieën
    public function index()
    {
        $categories = Category::orderBy('name')->get();

        return view('pages.categories', compact('categories'));
    }

    // Merken binnen een categorie
    public function show(Category $category)
    {
        $brands = Brand::whereHas('manuals', function ($query) use ($category) {
            $query->where('category_id', $category->id);
        })->orderBy('name')->get();

        return view('pages.product_category_brands',
            compact('category', 'brands'));
    }

    // Modellen binnen een categorie en merk
    public function brand(Category $category, Brand $brand)
    {
        $manuals = Manual::where('category_id', $category->id)
            ->where('brand_id', $brand->id)
            ->orderBy('name')
            ->get();

        abort_if($manuals->isEmpty(), 404);

        return view('pages.category_manuals',
            compact('category', 'brand', 'manuals'));
    }
}
