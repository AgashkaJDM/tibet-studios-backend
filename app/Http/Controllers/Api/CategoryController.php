<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * GET /api/categories?lang=ru
     * Active categories in the admin's order, with the number of visible products.
     */
    public function index()
    {
        $categories = Category::query()
            ->active()
            ->withCount(['products' => fn ($products) => $products->where('is_active', true)])
            ->ordered()
            ->get();

        return CategoryResource::collection($categories);
    }

    /**
     * GET /api/categories/{slug}
     */
    public function show(string $slug)
    {
        $category = Category::query()
            ->active()
            ->where('slug', $slug)
            ->withCount(['products' => fn ($products) => $products->where('is_active', true)])
            ->firstOrFail();

        return new CategoryResource($category);
    }
}
