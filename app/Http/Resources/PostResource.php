<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'date' => $this->published_at?->translatedFormat('d M Y'),
            'minutes' => $this->reading_minutes,
            'body' => $this->body,   // HTML dari RichEditor
            'cover' => $this->getFirstMediaUrl('cover', 'large') ?: null,
            'seo' => [
                'title' => $this->seo_title ?: $this->title,
                'description' => $this->seo_description ?: $this->excerpt,
                'image' => $this->getFirstMediaUrl('cover') ?: null,
            ],
        ];
    }
}
