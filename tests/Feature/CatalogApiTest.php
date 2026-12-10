<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogApiTest extends TestCase
{
    use RefreshDatabase;

    private function category(string $slug = 'flyers', bool $active = true): Category
    {
        $category = new Category();
        $category->slug = $slug;
        $category->name_tk = 'Flyerler';
        $category->name_ru = 'Флаеры';
        $category->name_en = 'Flyers';
        $category->is_active = $active;
        $category->save();

        return $category;
    }

    private function product(Category $category, string $slug, array $extra = []): Product
    {
        $product = new Product();
        $product->category_id = $category->id;
        $product->slug = $slug;
        $product->name_tk = $extra['name_tk'] ?? 'A5 flyerler';
        $product->name_ru = $extra['name_ru'] ?? 'Флаеры А5';
        $product->name_en = $extra['name_en'] ?? null;
        $product->is_featured = $extra['featured'] ?? false;
        $product->is_active = $extra['active'] ?? true;
        $product->save();

        $image = new ProductImage();
        $image->product_id = $product->id;
        $image->path = '/images/products/'.$slug.'.jpg';
        $image->sort_order = 1;
        $image->save();

        return $product;
    }

    public function test_categories_are_translated(): void
    {
        $this->category();

        $this->getJson('/api/categories')->assertOk()->assertJsonPath('data.0.name', 'Flyerler');
        $this->getJson('/api/categories?lang=ru')->assertJsonPath('data.0.name', 'Флаеры');
        $this->getJson('/api/categories?lang=en')->assertJsonPath('data.0.name', 'Flyers');
        $this->getJson('/api/categories?lang=xx')->assertJsonPath('data.0.name', 'Flyerler');
    }

    public function test_empty_translation_falls_back_to_another_language(): void
    {
        $this->product($this->category(), 'a5');

        // name_en is empty, so English falls back to Turkmen
        $this->getJson('/api/products/a5?lang=en')->assertOk()->assertJsonPath('data.name', 'A5 flyerler');
    }

    public function test_hidden_category_and_products_are_not_public(): void
    {
        $hidden = $this->category('secret', false);
        $this->product($hidden, 'in-hidden-category');
        $this->product($this->category(), 'hidden-product', ['active' => false]);

        $this->getJson('/api/categories')->assertJsonCount(1, 'data');
        $this->getJson('/api/categories/secret')->assertNotFound();
        $this->getJson('/api/products')->assertJsonCount(0, 'data');
        $this->getJson('/api/products/in-hidden-category')->assertNotFound();
        $this->getJson('/api/products/hidden-product')->assertNotFound();
    }

    public function test_products_can_be_filtered(): void
    {
        $flyers = $this->category();
        $cards = $this->category('business-cards');
        $this->product($flyers, 'a5', ['featured' => true]);
        $this->product($cards, 'standard', ['name_tk' => 'Wizitkalar', 'name_ru' => 'Визитки']);

        $this->getJson('/api/products?category=flyers')->assertJsonCount(1, 'data')->assertJsonPath('data.0.slug', 'a5');
        $this->getJson('/api/products?featured=1')->assertJsonCount(1, 'data');
        $this->getJson('/api/products?q=визи')->assertJsonCount(1, 'data')->assertJsonPath('data.0.slug', 'standard');
    }

    public function test_product_has_images_category_and_related(): void
    {
        $flyers = $this->category();
        $this->product($flyers, 'a5');
        $this->product($flyers, 'brochure');

        $this->getJson('/api/products/a5')
            ->assertOk()
            ->assertJsonPath('data.category.slug', 'flyers')
            ->assertJsonPath('data.images.0.url', '/images/products/a5.jpg')
            ->assertJsonPath('data.cover_url', '/images/products/a5.jpg')
            ->assertJsonCount(1, 'related')
            ->assertJsonPath('related.0.slug', 'brochure');
    }

    public function test_banners_are_public_and_translated(): void
    {
        $banner = new \App\Models\Banner();
        $banner->title_tk = 'Banner';
        $banner->title_ru = 'Баннер';
        $banner->image = '/images/banner.jpg';
        $banner->link = '/category/flyers';
        $banner->save();

        $hidden = new \App\Models\Banner();
        $hidden->image = '/images/hidden.jpg';
        $hidden->is_active = false;
        $hidden->save();

        $this->getJson('/api/banners?lang=ru')->assertOk()->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.alt', 'Баннер')
            ->assertJsonPath('data.0.link', '/category/flyers')
            ->assertJsonPath('data.0.image_url', '/images/banner.jpg');
    }

    public function test_product_view_is_counted(): void
    {
        $product = $this->product($this->category(), 'a5');

        $this->postJson('/api/products/a5/view')->assertNoContent();
        $this->postJson('/api/products/a5/view')->assertNoContent();

        $this->assertSame(2, (int) $product->fresh()->views_count);
    }
}
