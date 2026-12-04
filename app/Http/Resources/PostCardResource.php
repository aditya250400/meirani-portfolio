<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostCardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'date' => $this->published_at?->translatedFormat('d M Y'),
            'minutes' => $this->reading_minutes,
            'cover' => $this->getFirstMediaUrl('cover', 'thumb') ?: null,
            'url' => route('blog.show', $this->slug),
        ];
    }
}
