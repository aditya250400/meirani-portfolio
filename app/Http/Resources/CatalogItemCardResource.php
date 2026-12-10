<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CatalogItemCardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'image' => $this->getFirstMediaUrl('image', 'thumb') ?: null,
            'category' => $this->category?->name,
            'category_slug' => $this->category?->slug,
            'price_label' => $this->price_label,
            'price_badge' => $this->price_type?->badge(),
            'url' => route('catalogs.show', $this->slug),
        ];
    }
}
