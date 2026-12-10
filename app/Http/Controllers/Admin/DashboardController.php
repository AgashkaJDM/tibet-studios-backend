<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;

class DashboardController extends Controller
{
    /** GET /admin  Cards: [title, count, route name, icon], and the most viewed products. */
    public function index()
    {
        return view('admin.dashboard', [
            'counts' => [
                ['Categories', Category::count(), 'admin.categories.index', 'bi-grid'],
                ['Products', Product::count(), 'admin.products.index', 'bi-box-seam'],
                ['Banners', Banner::count(), 'admin.banners.index', 'bi-images'],
                ['Product views', number_format((int) Product::sum('views_count')), 'admin.products.index', 'bi-eye'],
            ],
            'topProducts' => Product::query()->with('category')->where('views_count', '>', 0)
                ->orderByDesc('views_count')->limit(10)->get(),
        ]);
    }
}
