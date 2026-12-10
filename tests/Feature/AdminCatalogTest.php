<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCatalogTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): Admin
    {
        $admin = new Admin();
        $admin->name = 'Admin';
        $admin->username = 'admin';
        $admin->password = 'password';
        $admin->save();

        return $admin;
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/products')->assertRedirect('/admin/login');
    }

    public function test_admin_can_login(): void
    {
        $this->admin();

        $this->post('/admin/login', ['username' => 'admin', 'password' => 'wrong'])->assertSessionHasErrors('username');
        $this->post('/admin/login', ['username' => 'admin', 'password' => 'password'])->assertRedirect('/admin');
        $this->get('/admin')->assertOk()->assertSee('Dashboard');
    }

    public function test_admin_can_manage_a_category_and_a_product(): void
    {
        $this->actingAs($this->admin(), 'admin');

        $this->post('/admin/categories', [
            'name_tk' => 'Menu',
            'name_ru' => 'Меню',
            'name_en' => 'Menu',
            'is_active' => '1',
        ])->assertRedirect('/admin/categories');

        $category = Category::where('slug', 'menu')->firstOrFail();
        $this->assertTrue($category->is_active);

        $this->post('/admin/products', [
            'category_id' => $category->id,
            'name_tk' => 'Restoran menýusy',
            'name_en' => 'Restaurant menu',
            'is_featured' => '1',
            'is_active' => '1',
        ])->assertRedirect('/admin/products');

        $product = Product::where('slug', 'restaurant-menu')->firstOrFail();
        $this->assertTrue($product->is_featured);

        $this->put('/admin/products/'.$product->id, [
            'category_id' => $category->id,
            'name_tk' => 'Täze at',
            'is_featured' => '0',
            'is_active' => '0',
        ])->assertRedirect('/admin/products');

        $product->refresh();
        $this->assertSame('Täze at', $product->name_tk);
        $this->assertSame('restaurant-menu', $product->slug); // the slug does not change
        $this->assertFalse($product->is_active);

        $this->delete('/admin/categories/'.$category->id)->assertRedirect('/admin/categories');
        $this->assertDatabaseCount('products', 0);
    }

    public function test_turkmen_name_is_required(): void
    {
        $this->actingAs($this->admin(), 'admin');

        $this->post('/admin/categories', ['name_ru' => 'Меню'])->assertSessionHasErrors('name_tk');
    }
}
