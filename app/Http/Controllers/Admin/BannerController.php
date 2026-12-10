<?php

namespace App\Http\Controllers\Admin;

use App\Models\Banner;

class BannerController extends SimpleCrudController
{
    protected function config(): array
    {
        return [
            'model' => Banner::class,
            'route' => 'admin.banners',
            'title' => 'Banners (big picture on the home page)',
            'translated' => [
                'title' => ['Short description of the picture (optional, for search engines and screen readers)', 'input', 255, false],
            ],
            'plain' => [
                'link' => ['Link when the banner is clicked (optional)', 'nullable|string|max:255|regex:#^(/|https?://)#', 'Example: /category/flyers or /product/a5-flyers or https://... Leave empty for a banner without a link.'],
            ],
            'image' => ['Banner picture (wide, 1920x840 px is best; it is cropped to this shape. On phones the left and right edges can be cut, keep the important part in the middle)', 1920, 840, 'banners'],
            'list' => 'link',
            'list_label' => 'Link',
        ];
    }
}
