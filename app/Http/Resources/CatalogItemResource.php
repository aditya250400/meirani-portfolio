<?php

namespace App\Http\Resources;

use App\Support\Html;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CatalogItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'image' => $this->getFirstMediaUrl('image', 'large') ?: null,
            'category' => [
                'name' => $this->category->name,
                'slug' => $this->category->slug,
                'description' => $this->category->description,
            ],
            'price_label' => $this->price_label,
            'price_badge' => $this->price_type?->badge(),
            'content' => Html::sanitize($this->content),   // aman untuk dangerouslySetInnerHTML
            'seo' => [
                'title' => $this->seo_title ?: $this->title,
                'description' => $this->seo_description ?: $this->excerpt,
                'image' => $this->getFirstMediaUrl('image') ?: null,   // file asli untuk og:image
            ],
        ];
    }
}
