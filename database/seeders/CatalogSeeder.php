<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Banner;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    /**
     * Demo catalog from database/seeders/data/catalog.json (6 categories, 3 products each).
     * Photos are files of the Vue project: "/images/..." = frontend/public/images/...
     * Safe to run again: rows are matched by slug.
     */
    public function run(): void
    {
        $catalog = json_decode(file_get_contents(__DIR__.'/data/catalog.json'), true, flags: JSON_THROW_ON_ERROR);

        foreach ($catalog as $item) {
            $category = Category::where('slug', $item['slug'])->first() ?? new Category();
            $category->slug = $item['slug'];
            $this->translated($category, 'name', $item['name']);
            $this->translated($category, 'description', $item['desc']);
            $category->cover_image = $item['cover'];
            $category->sort_order = $item['sort_order'];
            $category->is_active = true;
            $category->save();

            foreach ($item['products'] as $data) {
                $product = Product::where('slug', $data['slug'])->first() ?? new Product();
                $product->slug = $data['slug'];
                $product->category_id = $category->id;
                $this->translated($product, 'name', $data['name']);
                $this->translated($product, 'description', $data['desc']);
                $product->is_featured = $data['featured'];
                $product->sort_order = $data['sort_order'];
                $product->is_active = true;
                $product->save();

                $product->images()->delete();

                foreach ($data['images'] as $order => $path) {
                    $image = new ProductImage();
                    $image->product_id = $product->id;
                    $image->path = $path;
                    $image->sort_order = $order + 1;
                    $image->save();
                }
            }
        }

        $this->seedContent();
    }

    /** Demo banner. Only when the table is empty, so admin changes are never overwritten. */
    public function seedContent(): void
    {
        $data = json_decode(file_get_contents(__DIR__.'/data/content.json'), true, flags: JSON_THROW_ON_ERROR);

        if (Banner::count() === 0) {
            foreach ($data['banners'] as $order => $item) {
                $banner = new Banner();
                $this->translated($banner, 'title', $item['title']);
                $banner->image = $item['image'];
                $banner->link = $item['link'];
                $banner->sort_order = $order + 1;
                $banner->save();
            }
        }
    }

    private function translated($model, string $field, array $values): void
    {
        foreach ($values as $locale => $text) {
            $model->{$field.'_'.$locale} = $text;
        }
    }
}
