<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * GET /api/products
     * Filters (all optional):
     *   category=flyers   category slug
     *   featured=1        only products marked "featured" (home page)
     *   q=card            search in the names (all languages)
     *   per_page=12       max 50
     */
    public function index(Request $request)
    {
        $request->validate([
            'category' => 'nullable|string|max:255',
            'featured' => 'nullable|boolean',
            'q' => 'nullable|string|max:100',
            'per_page' => 'nullable|integer|between:1,50',
        ]);

        $query = Product::query()->visible()->with(['category', 'images'])->ordered();

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($category) => $category->where('slug', $request->input('category')));
        }

        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        if ($request->filled('q')) {
            $needle = '%'.addcslashes(mb_strtolower($request->input('q')), '%_\\').'%';

            $query->where(function ($search) use ($needle) {
                foreach (config('tibet.locales') as $locale) {
                    $search->orWhereRaw('LOWER(name_'.$locale.') LIKE ?', [$needle]);
                }
            });
        }

        return ProductResource::collection(
            $query->paginate($request->integer('per_page', 12))->withQueryString()
        );
    }

    /**
     * GET /api/products/{slug}
     * One product with its gallery. "related" = other products of the same category.
     */
    public function show(Request $request, string $slug)
    {
        $product = Product::query()
            ->visible()
            ->with(['category', 'images'])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Product::query()
            ->visible()
            ->with(['category', 'images'])
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->ordered()
            ->limit(4)
            ->get();

        return (new ProductResource($product))->additional([
            'related' => $related->map(fn ($item) => (new ProductResource($item))->resolve($request))->all(),
        ]);
    }
}
