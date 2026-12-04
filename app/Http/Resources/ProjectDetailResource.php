<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'platform' => $this->platform?->name,
            'year' => $this->year,
            'role' => $this->role,
            // 'thumbnail' => $this->getFirstMediaUrl('thumbnail', 'thumb') ?: null,
            'tools' => $this->tools ?? [],
            'description' => $this->description,   // HTML dari RichEditor
            'youtube_id' => $this->youtube_id,
            'try_url' => $this->try_url,
            'gallery' => $this->getMedia('gallery')->map(fn($m) => [
                'url' => $m->getUrl('large'),
                'alt' => $m->name,
            ])->values(),
            'seo' => [
                'title' => $this->seo_title ?: $this->title,
                'description' => $this->seo_description ?: $this->summary,
                'image' => $this->getFirstMediaUrl('thumbnail') ?: null,
            ],
        ];
    }
}
