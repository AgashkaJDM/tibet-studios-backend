<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BannerResource;
use App\Models\Product;
use App\Models\Banner;

class ContentController extends Controller
{
    /** GET /api/banners  Banners of the home page, in the admin's order. */
    public function banners()
    {
        return BannerResource::collection(Banner::query()->active()->ordered()->get());
    }

    /** POST /api/products/{slug}/view  Counts one view of a product page (used by the admin statistics). */
    public function productView(string $slug)
    {
        Product::query()->visible()->where('slug', $slug)->increment('views_count');

        return response()->noContent();
    }
}
