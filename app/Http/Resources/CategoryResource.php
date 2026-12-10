<?php

namespace App\Http\Resources;

use App\Services\ImageUrl;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->tr('name'),
            'description' => $this->tr('description'),
            'cover_url' => ImageUrl::api($this->cover_image),
            'products_count' => $this->whenCounted('products'),
        ];
    }
}
