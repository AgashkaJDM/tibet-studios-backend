<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    private function login(): void
    {
        $admin = new Admin();
        $admin->name = 'Admin';
        $admin->username = 'admin';
        $admin->password = 'password';
        $admin->save();

        $this->actingAs($admin, 'admin');
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/admin/banners')->assertRedirect('/admin/login');
    }

    public function test_pages_open_and_dashboard_shows_views(): void
    {
        $this->login();

        foreach (['/admin', '/admin/banners', '/admin/banners/create'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
