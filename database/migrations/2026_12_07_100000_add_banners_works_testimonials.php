<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Product page views (shown in the admin dashboard)
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('views_count')->default(0)->after('sort_order');
        });

        // Big banner(s) on the home page: just a picture and an optional link
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title_tk')->nullable();          // alt text of the picture (for screen readers and search)
            $table->string('title_ru')->nullable();
            $table->string('title_en')->nullable();
            $table->string('image');                         // path on the public disk, or "/images/..." from the frontend
            $table->string('link')->nullable();              // "/category/flyers" or "https://..."
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Portfolio: finished works
        Schema::create('works', function (Blueprint $table) {
            $table->id();
            $table->string('title_tk');
            $table->string('title_ru')->nullable();
            $table->string('title_en')->nullable();
            $table->text('description_tk')->nullable();
            $table->text('description_ru')->nullable();
            $table->text('description_en')->nullable();
            $table->string('image');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Customer reviews
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('author');
            $table->string('company')->nullable();
            $table->text('text_tk');
            $table->text('text_ru')->nullable();
            $table->text('text_en')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('works');
        Schema::dropIfExists('banners');

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('views_count');
        });
    }
};
