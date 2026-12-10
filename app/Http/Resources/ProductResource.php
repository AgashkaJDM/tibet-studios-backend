<?php

namespace App\Http\Resources;

use App\Services\ImageUrl;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $images = $this->relationLoaded('images') ? $this->images : null;

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->tr('name'),
            'description' => $this->tr('description'),
            'is_featured' => $this->is_featured,
            'cover_url' => ImageUrl::api($images?->first()?->path),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'images' => $this->whenLoaded('images', fn () => $images->map(fn ($image) => [
                'id' => $image->id,
                'url' => ImageUrl::api($image->path),
            ])->values()),
        ];
    }
}
