<?php

namespace App\Http\Resources;

use App\Services\ImageUrl;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'alt' => $this->tr('title'),
            'link' => $this->link,
            'image_url' => ImageUrl::api($this->image),
        ];
    }
}
