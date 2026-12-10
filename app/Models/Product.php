<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use App\Services\ImageUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use Translatable;

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    /** Visible products: the product and its category are both active. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereHas('category', fn ($category) => $category->where('is_active', true));
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /** Delete the product and the uploaded files that belong to it. */
    public function deleteWithFiles(): void
    {
        $paths = $this->images()->pluck('path')->all();

        $this->delete(); // the database removes product_images rows (cascade)

        Storage::disk(ImageUrl::disk())->delete(ImageUrl::onlyStored($paths));
    }
}
