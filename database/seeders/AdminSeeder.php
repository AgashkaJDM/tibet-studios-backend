<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Admin panel login. Set ADMIN_USERNAME / ADMIN_PASSWORD in .env before seeding;
     * the defaults (admin / password) are for local development only.
     */
    public function run(): void
    {
        $username = env('ADMIN_USERNAME', 'admin');

        $admin = Admin::where('username', $username)->first() ?? new Admin();
        $admin->username = $username;
        $admin->name = 'Admin';
        $admin->password = env('ADMIN_PASSWORD', 'password'); // hashed by the "hashed" cast
        $admin->save();
    }
}
